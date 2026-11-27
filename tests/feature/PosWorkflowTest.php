<?php

namespace Tests\Feature;

use App\Database\Seeds\DatabaseSeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Services;

/**
 * Checks the main midterm requirements against a real MySQL test database.
 * See README "Running the tests" for the test database settings.
 *
 * @internal
 */
final class PosWorkflowTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = DatabaseSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();

        // CSRF is tested by the framework itself; switch it off for these requests.
        $filters = config('Filters');
        $filters->globals['before'] = array_values(array_diff($filters->globals['before'], ['csrf']));
        Services::injectMock('filters', Services::filters($filters, false));
    }

    private function asStaff(int $userId = 1): self
    {
        return $this->withSession(['user_id' => $userId, 'username' => 'admin', 'full_name' => 'System Administrator']);
    }

    public function testManagementPagesRequireLogin(): void
    {
        foreach (['dashboard', 'products', 'products/new', 'customers', 'customers/new', 'users', 'users/new', 'sales', 'sales/new'] as $page) {
            $result = $this->get($page);
            $result->assertRedirectTo(site_url('login'));
        }

        $this->post('sales', ['product_id' => 1, 'quantity' => 1])->assertRedirectTo(site_url('login'));
        $this->seeNumRecords(4, 'sales', []);
    }

    public function testLoggedInStaffCanOpenManagementPages(): void
    {
        foreach (['dashboard', 'products', 'customers', 'users', 'sales', 'sales/new'] as $page) {
            $this->asStaff()->get($page)->assertOK();
        }
    }

    public function testLoginWithCorrectAndWrongPassword(): void
    {
        $this->post('login', ['username' => 'admin', 'password' => 'wrong-password'])
            ->assertSee('The username or password is incorrect.');

        $result = $this->post('login', ['username' => 'admin', 'password' => 'password']);
        $result->assertRedirectTo(site_url('dashboard'));
        $result->assertSessionHas('user_id', 1);
    }

    public function testRecordingASaleLowersStock(): void
    {
        // Product 3 (Canned Sardines) starts with 45 in stock and costs 25.00.
        $this->asStaff(2)->post('sales', ['product_id' => 3, 'customer_id' => 2, 'quantity' => 4])
            ->assertRedirectTo(site_url('sales'));

        $this->seeInDatabase('products', ['id' => 3, 'stock_quantity' => 41]);
        $this->seeInDatabase('sales', ['product_id' => 3, 'customer_id' => 2, 'sold_by' => 2, 'quantity' => 4, 'total_price' => '100.00']);
    }

    public function testSaleWithoutCustomerIsAllowed(): void
    {
        $this->asStaff()->post('sales', ['product_id' => 1, 'customer_id' => '', 'quantity' => 2])
            ->assertRedirectTo(site_url('sales'));

        $this->seeInDatabase('sales', ['product_id' => 1, 'customer_id' => null, 'quantity' => 2]);
    }

    public function testSellingMoreThanStockIsRejected(): void
    {
        // Product 7 (Laundry Soap Bar) has only 3 in stock.
        $result = $this->asStaff()->post('sales', ['product_id' => 7, 'quantity' => 5]);

        $result->assertOK();
        $result->assertSee('Not enough stock for Laundry Soap Bar. You asked for 5, but only 3 are left.');
        $this->seeInDatabase('products', ['id' => 7, 'stock_quantity' => 3]);
        $this->seeNumRecords(4, 'sales', []);
    }

    public function testInvalidQuantityIsRejected(): void
    {
        $this->asStaff()->post('sales', ['product_id' => 1, 'quantity' => 0])
            ->assertSee('The quantity must be a whole number of at least 1.');
        $this->seeInDatabase('products', ['id' => 1, 'stock_quantity' => 120]);
    }

    public function testProductCrudAndArchive(): void
    {
        $this->asStaff()->post('products', ['name' => 'Bread Loaf', 'price' => '65.00', 'stock_quantity' => '10'])
            ->assertRedirectTo(site_url('products'));
        $this->seeInDatabase('products', ['name' => 'Bread Loaf', 'stock_quantity' => 10]);

        $id = $this->grabFromDatabase('products', 'id', ['name' => 'Bread Loaf']);
        $this->asStaff()->post("products/{$id}", ['name' => 'Bread Loaf', 'price' => '70.00', 'stock_quantity' => '15'])
            ->assertRedirectTo(site_url('products'));
        $this->seeInDatabase('products', ['id' => $id, 'price' => '70.00', 'stock_quantity' => 15]);

        // No sales yet: really deleted.
        $this->asStaff()->post("products/{$id}/delete");
        $this->dontSeeInDatabase('products', ['id' => $id]);

        // Product 1 has sales: archived instead, and hidden from Record Sale.
        $this->asStaff()->post('products/1/delete');
        $this->seeInDatabase('products', ['id' => 1]);
        $this->dontSeeInDatabase('products', ['id' => 1, 'archived_at' => null]);
        $this->asStaff()->get('sales/new')->assertDontSee('Bottled Water 500ml');
    }

    public function testProductValidation(): void
    {
        $result = $this->asStaff()->post('products', ['name' => '', 'price' => 'abc', 'stock_quantity' => '-2']);
        $result->assertSee('The name field is required.');
        $result->assertSee('The stock quantity must be a whole number, 0 or more.');
        $this->seeNumRecords(7, 'products', []);
    }

    public function testCustomerCrud(): void
    {
        $this->asStaff()->post('customers', ['full_name' => 'Lara Cruz', 'email' => 'not-an-email'])
            ->assertSee('The email field must contain a valid email address.');

        $this->asStaff()->post('customers', ['full_name' => 'Lara Cruz', 'email' => 'lara@example.com', 'phone' => '0917 000 1111'])
            ->assertRedirectTo(site_url('customers'));
        $id = $this->grabFromDatabase('customers', 'id', ['email' => 'lara@example.com']);

        $this->asStaff()->post("customers/{$id}", ['full_name' => 'Lara Dela Cruz', 'email' => 'lara@example.com', 'phone' => ''])
            ->assertRedirectTo(site_url('customers'));
        $this->seeInDatabase('customers', ['id' => $id, 'full_name' => 'Lara Dela Cruz']);

        $this->asStaff()->post("customers/{$id}/delete");
        $this->dontSeeInDatabase('customers', ['id' => $id]);

        // Customer 1 has sales and is kept.
        $this->asStaff()->post('customers/1/delete');
        $this->seeInDatabase('customers', ['id' => 1]);
    }

    public function testStaffPasswordIsHashedAndCanLogIn(): void
    {
        $this->asStaff()->post('users', [
            'username' => 'pedro', 'full_name' => 'Pedro Penduko',
            'password' => 'Secret123!', 'password_confirm' => 'Secret123!',
        ])->assertRedirectTo(site_url('users'));

        $hash = $this->grabFromDatabase('users', 'password', ['username' => 'pedro']);
        $this->assertNotSame('Secret123!', $hash);
        $this->assertTrue(password_verify('Secret123!', $hash));

        $id = $this->grabFromDatabase('users', 'id', ['username' => 'pedro']);
        $this->asStaff()->post("users/{$id}", ['username' => 'pedro', 'full_name' => 'Pedro P.', 'password' => '', 'password_confirm' => '']);
        $this->assertSame($hash, $this->grabFromDatabase('users', 'password', ['id' => $id]));

        $this->asStaff()->post("users/{$id}/delete");
        $this->dontSeeInDatabase('users', ['id' => $id]);
    }

    public function testStaffValidationAndProtectedDeletes(): void
    {
        $this->asStaff()->post('users', [
            'username' => 'admin', 'full_name' => 'Copy', 'password' => 'short', 'password_confirm' => 'other',
        ])->assertSee('That username is already taken.');

        // Cannot delete yourself, and cannot delete staff with sales.
        $this->asStaff(1)->post('users/1/delete');
        $this->seeInDatabase('users', ['id' => 1]);
        $this->asStaff(1)->post('users/2/delete');
        $this->seeInDatabase('users', ['id' => 2]);
    }
}
