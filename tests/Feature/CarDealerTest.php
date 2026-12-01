<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\CarCategory;
use App\Models\CarModel;
use App\Models\CarView;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarDealerTest extends TestCase
{
    use RefreshDatabase;

    private Brand $brand;

    private CarCategory $category;

    private CarModel $model;

    protected function setUp(): void
    {
        parent::setUp();

        $this->brand = Brand::create(['brandName' => 'TOYOTA', 'description' => 'Japanese', 'brandImageURL' => 'https://example.com/b.jpg']);
        $this->category = $this->brand->categories()->create(['categoryName' => 'Supra', 'imageURL' => 'https://example.com/c.jpg', 'brochureLink' => 'https://example.com/c.pdf']);
        $this->model = $this->category->carModels()->create(['modelName' => 'Supra A/T', 'description' => 'Automatic']);
    }

    private function actingAsAdmin(): static
    {
        return $this->actingAs(User::factory()->admin()->create());
    }

    private function booking(array $overrides = []): array
    {
        return $overrides + ['name' => 'Jane', 'email' => 'jane@example.com', 'date' => now()->addDays(2)->toDateString(), 'time' => '10:30'];
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/aboutUsPage', '/viewCarPage', "/carDetailPage/{$this->category->id}", '/loginPage', '/loginPage/reg'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/')->assertSee('Supra');
        $this->get("/carDetailPage/{$this->category->id}")->assertSee('<title>Supra</title>', false);
        $this->get('/carDetailPage/999')->assertNotFound();
    }

    public function test_pages_render_with_an_empty_inventory(): void
    {
        $this->brand->delete();

        $this->get('/')->assertOk();
        $this->get('/viewCarPage')->assertOk();
    }

    public function test_admin_pages_render(): void
    {
        $this->actingAsAdmin();

        foreach (['/updateCarPage', "/updateCarPage/{$this->brand->id}", '/createBrandFormPage', "/createCarFormPage/{$this->brand->id}", "/updateCarFormPage/{$this->model->id}", '/viewAppointmentPage'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_seeding_creates_an_admin(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'admin@example.com', 'role' => 'admin']);
        $this->get('/')->assertOk();
    }

    public function test_inventory_management_is_admin_only(): void
    {
        $this->get('/updateCarPage')->assertRedirect('/loginPage');
        $this->delete("/brands/{$this->brand->id}")->assertRedirect('/loginPage');

        $this->actingAs(User::factory()->create());
        $this->get('/updateCarPage')->assertForbidden();
        $this->delete("/brands/{$this->brand->id}")->assertForbidden();
        $this->get('/viewAppointmentPage')->assertForbidden();

        $this->assertModelExists($this->brand);
    }

    public function test_bookings_require_login(): void
    {
        $this->post("/bookCarPage/{$this->model->id}", $this->booking())->assertRedirect('/loginPage');
        $this->post('/afterSalesPage', $this->booking(['description' => 'Service']))->assertRedirect('/loginPage');

        $this->assertDatabaseCount('car_views', 0);
        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_user_books_a_car_view_and_returns_to_the_cars_category(): void
    {
        // Offsets model ids from category ids, which a wrong redirect would otherwise hide.
        $model = $this->category->carModels()->create(['modelName' => 'Supra M/T', 'description' => 'Manual']);
        $this->actingAs(User::factory()->create());

        $this->get("/bookCarPage/{$model->id}")->assertOk();
        $this->get('/bookCarPage/999')->assertNotFound();
        $this->post("/bookCarPage/{$model->id}", $this->booking())->assertRedirect("/carDetailPage/{$this->category->id}");
        $this->assertDatabaseHas('car_views', ['car_model_id' => $model->id, 'email' => 'jane@example.com']);

        $this->post("/bookCarPage/{$model->id}", $this->booking(['date' => now()->toDateString()]))->assertSessionHasErrors('date');
    }

    public function test_user_books_a_service_appointment(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/afterSalesPage')->assertOk();
        $this->post('/afterSalesPage', $this->booking(['description' => 'Oil change']))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('appointments', ['description' => 'Oil change']);
    }

    public function test_contact_message_reaches_the_admin(): void
    {
        $this->post('/contacts/submit', ['full_name' => 'Jane', 'email' => 'jane@example.com', 'phone_number' => '0123', 'message' => 'Call me back'])
            ->assertSessionHas('success');

        $this->actingAsAdmin()->get('/viewAppointmentPage')->assertSee('Call me back');
    }

    public function test_admin_creates_brand_once(): void
    {
        $data = ['brand' => 'honda', 'brand_desc' => 'Japanese', 'brandImageURL' => 'https://example.com/h.jpg'];

        $this->actingAsAdmin()->post('/createBrand', $data)->assertRedirect('/updateCarPage');
        $this->assertDatabaseHas('brands', ['brandName' => 'HONDA']);
        $this->post('/createBrand', $data)->assertSessionHasErrors('brand');
    }

    public function test_admin_creates_car_in_existing_category(): void
    {
        $data = ['category_id' => $this->category->id, 'model' => 'Supra M/T', 'modelDesc' => 'Manual'];

        $this->actingAsAdmin()->post("/createCar/{$this->brand->id}", $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('car_models', ['modelName' => 'Supra M/T', 'car_categories_id' => $this->category->id]);
        $this->post("/createCar/{$this->brand->id}", $data)->assertSessionHasErrors('model');
    }

    public function test_admin_creates_car_in_new_category(): void
    {
        $this->actingAsAdmin();
        $data = ['category_id' => 'new', 'model' => 'GR Corolla', 'modelDesc' => 'Hot hatch'];

        $this->post("/createCar/{$this->brand->id}", $data)->assertSessionHasErrors(['category', 'brochureLink', 'imageURL']);

        $data += ['category' => 'Corolla', 'brochureLink' => 'https://example.com/x.pdf', 'imageURL' => 'https://example.com/x.jpg'];
        $this->post("/createCar/{$this->brand->id}", $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('car_categories', ['categoryName' => 'Corolla', 'brand_id' => $this->brand->id]);
    }

    public function test_car_cannot_join_another_brands_category(): void
    {
        $other = Brand::create(['brandName' => 'FORD', 'description' => 'American', 'brandImageURL' => 'https://example.com/f.jpg']);
        $data = ['category_id' => $this->category->id, 'model' => 'Mustang', 'modelDesc' => 'V8'];

        $this->actingAsAdmin()->post("/createCar/{$other->id}", $data)->assertSessionHasErrors('category_id');
    }

    public function test_admin_edits_car_keeping_its_name(): void
    {
        $this->actingAsAdmin()->put("/updateCarModel/{$this->model->id}", [
            'category_id' => $this->category->id, 'model' => 'Supra A/T', 'modelDesc' => 'Updated',
            'brochureLink' => 'https://example.com/new.pdf', 'imageURL' => 'https://example.com/new.jpg',
        ])->assertRedirect("/updateCarPage/{$this->brand->id}")->assertSessionHasNoErrors();

        $this->assertSame('Updated', $this->model->refresh()->description);
        $this->assertSame('https://example.com/new.pdf', $this->category->refresh()->brochureLink);
    }

    public function test_moving_a_car_leaves_the_target_categorys_media_alone(): void
    {
        $target = $this->brand->categories()->create(['categoryName' => 'Corolla', 'imageURL' => 'https://example.com/t.jpg', 'brochureLink' => 'https://example.com/t.pdf']);

        $this->actingAsAdmin()->put("/updateCarModel/{$this->model->id}", [
            'category_id' => $target->id, 'model' => 'Supra A/T', 'modelDesc' => 'Automatic',
            'brochureLink' => $this->category->brochureLink, 'imageURL' => $this->category->imageURL,
        ])->assertSessionHasNoErrors();

        $this->assertSame($target->id, $this->model->refresh()->car_categories_id);
        $this->assertSame('https://example.com/t.pdf', $target->refresh()->brochureLink);
    }

    public function test_deleting_a_booked_car_keeps_the_booking(): void
    {
        $view = CarView::create($this->booking(['car_model_id' => $this->model->id]));

        $this->actingAsAdmin()->delete("/cars/{$this->model->id}")->assertSessionHas('success');
        $this->assertModelMissing($this->model);
        $this->assertNull($view->refresh()->car_model_id);
        $this->get('/viewAppointmentPage')->assertOk()->assertSee('Model removed');
    }

    public function test_deleting_a_brand_or_category_cascades(): void
    {
        $this->actingAsAdmin()->delete("/categories/{$this->category->id}")->assertSessionHas('success');
        $this->assertModelMissing($this->model);

        $this->delete("/brands/{$this->brand->id}")->assertSessionHas('success');
        $this->assertModelMissing($this->brand);
    }

    public function test_register_login_and_logout(): void
    {
        $data = ['name' => 'Jane', 'email' => 'jane@example.com', 'password' => 'Secret#123', 'password_confirmation' => 'Secret#123'];

        $this->post('/registerPage', ['password' => 'weak', 'password_confirmation' => 'weak'] + $data)->assertSessionHasErrors('password');
        $this->post('/registerPage', ['role' => 'admin'] + $data)->assertRedirect('/loginPage');
        $this->assertDatabaseHas('users', ['email' => 'jane@example.com', 'role' => 'user']);

        $this->post('/loginPage', ['email' => 'jane@example.com', 'password' => 'Secret#123'])->assertRedirect('/');
        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_login_locks_out_after_repeated_failures(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/loginPage', ['email' => $user->email, 'password' => 'wrong'])->assertSessionMissing('lockout');
        }

        $this->post('/loginPage', ['email' => $user->email, 'password' => 'password'])->assertSessionHas('lockout');
        $this->assertGuest();
    }
}
