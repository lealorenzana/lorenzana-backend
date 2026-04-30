<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstNames = [
            'James', 'Mary', 'Robert', 'Patricia', 'Michael', 'Jennifer', 'William', 'Linda',
            'David', 'Barbara', 'Richard', 'Elizabeth', 'Joseph', 'Susan', 'Thomas', 'Jessica',
            'Charles', 'Sarah', 'Christopher', 'Karen', 'Daniel', 'Nancy', 'Matthew', 'Lisa',
            'Mark', 'Betty', 'Donald', 'Margaret', 'Steven', 'Sandra', 'Paul', 'Ashley',
            'Andrew', 'Kimberly', 'Joshua', 'Emily', 'Kenneth', 'Donna', 'Kevin', 'Michelle',
            'Brian', 'Dorothy', 'George', 'Carol', 'Edward', 'Amanda', 'Ronald', 'Melissa',
            'Anthony', 'Deborah', 'Frank', 'Stephanie', 'Ryan', 'Rebecca', 'Gary', 'Sharon',
            'Nicholas', 'Laura', 'Eric', 'Cynthia', 'Jonathan', 'Kathleen', 'Stephen', 'Amy',
            'Larry', 'Angela', 'Justin', 'Shirley', 'Scott', 'Anna', 'Brandon', 'Brenda',
            'Benjamin', 'Pamela', 'Samuel', 'Emma', 'Frank', 'Nicole', 'Gregory', 'Helen',
            'Alexander', 'Samantha', 'Raymond', 'Katherine', 'Patrick', 'Christine', 'Jack', 'Debra',
            'Dennis', 'Rachel', 'Jerry', 'Catherine', 'Tyler', 'Carolyn', 'Aaron', 'Janet',
            'Jose', 'Ruth', 'Adam', 'Maria', 'Henry', 'Heather', 'Douglas', 'Diane',
            'Zachary', 'Virginia', 'Peter', 'Julie', 'Kyle', 'Joyce', 'Walter', 'Victoria',
            'Harold', 'Olivia', 'Jeremy', 'Kelly', 'Keith', 'Christina', 'Samuel', 'Lauren',
            'Willie', 'Joan', 'Ralph', 'Evelyn', 'Roy', 'Judith', 'Russell', 'Megan',
            'Louis', 'Andrea', 'Philip', 'Cheryl', 'Johnny', 'Hannah', 'Ernest', 'Jackie',
            'Martin', 'Martha', 'Randall', 'Madison', 'Vincent', 'Teresa', 'Eugene', 'Gloria',
            'Arthur', 'Sara', 'Joe', 'Janice', 'Joe', 'Ann', 'Raymond', 'Abigail',
            'Terry', 'Alice', 'Sean', 'Sophia', 'Austin', 'Ruth', 'Gerald', 'Kathryn'
        ];

        $lastNames = [
            'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis',
            'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson',
            'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin', 'Lee', 'Perez', 'Thompson',
            'White', 'Harris', 'Sanchez', 'Clark', 'Ramirez', 'Lewis', 'Robinson', 'Young',
            'Allen', 'King', 'Wright', 'Scott', 'Torres', 'Peterson', 'Phillips', 'Campbell',
            'Parker', 'Evans', 'Edwards', 'Collins', 'Reyes', 'Stewart', 'Morris', 'Morales',
            'Murphy', 'Cook', 'Rogers', 'Gutierrez', 'Ortiz', 'Morgan', 'Cooper', 'Peterson',
            'Hunter', 'Hicks', 'Crawford', 'Henry', 'Boyd', 'Mason', 'Moreno', 'Kennedy',
            'Warren', 'Dixon', 'Ramos', 'Reeves', 'Burns', 'Gordon', 'Shaw', 'Holmes',
            'Rice', 'Robertson', 'Hunt', 'Black', 'Daniels', 'Palmer', 'Mills', 'Nicholson',
            'Grant', 'Knight', 'Ferguson', 'Stone', 'Hawkins', 'Dunn', 'Perkins', 'Hudson',
            'Spencer', 'Gardner', 'Stephens', 'Payne', 'Pierce', 'Berry', 'Matthews', 'Arnold',
            'Wagner', 'Willis', 'Ray', 'Watkins', 'Olson', 'Carroll', 'Duncan', 'Snyder',
            'Hart', 'Cunningham', 'Knight', 'Cruz', 'Stafford', 'Walls', 'Horne', 'Shelton',
            'Salazar', 'Sellers', 'Seals', 'Shields', 'Shelley', 'Sheridan', 'Sherrill', 'Shields',
            'Shinn', 'Shivas', 'Shoemaker', 'Shook', 'Shores', 'Short', 'Shotwell', 'Showalter',
            'Shawver', 'Shay', 'Shawd', 'Shawd', 'Shawcross', 'Shawn', 'Shawn', 'Shawver'
        ];

        $domains = ['gmail.com', 'yahoo.com', 'outlook.com', 'example.com', 'test.com', 'mail.com', 'webmail.com'];
        $roles = ['farmer', 'developer'];

        $users = [];
        $now = now();

        for ($i = 1; $i <= 500; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $role = $roles[array_rand($roles)];
            $email = strtolower($firstName) . '.' . strtolower($lastName) . $i . '@' . $domains[array_rand($domains)];

            $users[] = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'role' => $role,
                'email' => $email,
                'password' => Hash::make('password123'),
                'email_verified_at' => rand(0, 1) ? $now : null,
                'remember_token' => Str::random(10),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            // Insert in batches of 100 for better performance
            if ($i % 100 == 0) {
                DB::table('users')->insert($users);
                $users = [];
            }
        }

        // Insert remaining records
        if (!empty($users)) {
            DB::table('users')->insert($users);
        }
    }
}
