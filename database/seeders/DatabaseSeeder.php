use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        // First get or create the admin role
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        
        // Then create the admin user
        User::firstOrCreate(
            ['email' => '022bcsit0022sxc.edu.np'], 
            [
                'name' => 'Admin Aaryan', 
                'password' => Hash::make('hello123456'), 
                'role_id' => $adminRole->id, 
            ]
        );
    }
}
