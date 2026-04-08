<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Member;
use App\Models\MembershipPlan;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Attendance;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Admin user
        User::updateOrCreate(
            ['email' => 'admin@gym.com'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('123456'),
                'role'     => 'admin',
            ]
        );

        // ✅ Plans
        $plans = [
            ['name'=>'Basic Monthly','price'=>999,'duration'=>30,'description'=>'Perfect for beginners','features'=>['Gym access','Locker room','Basic equipment']],
            ['name'=>'Standard Monthly','price'=>1499,'duration'=>30,'description'=>'Most popular plan','features'=>['Cardio zone','Group classes','Nutrition guide']],
            ['name'=>'Premium Quarterly','price'=>3999,'duration'=>90,'description'=>'3 months value','features'=>['Unlimited classes','PT sessions','Diet consultation']],
            ['name'=>'Annual Gold','price'=>11999,'duration'=>365,'description'=>'Best value','features'=>['Unlimited PT','Priority booking','Discounts']],
        ];

        $planModels = [];

        foreach ($plans as $p) {
            $planModels[] = MembershipPlan::create([
                'name' => $p['name'],
                'price' => $p['price'],
                'duration' => $p['duration'], // ✅ FIXED
                'description' => $p['description'],
                'features' => json_encode($p['features']), // ✅ FIXED
                'is_active' => true
            ]);
        }

        // ✅ Members
        $membersData = [
            ['Rahul Sharma','rahul@email.com','9876543210','male','A+'],
            ['Priya Patel','priya@email.com','9876543211','female','B+'],
            ['Amit Verma','amit@email.com','9876543212','male','O+'],
            ['Sneha Gupta','sneha@email.com','9876543213','female','AB+'],
        ];

        foreach ($membersData as $i => [$name,$email,$phone,$gender,$bg]) {

            $joinedDate = now()->subDays(rand(10,100));

            $member = Member::create([
                'member_id'   => Member::generateMemberId(),
                'name'        => $name,
                'email'       => $email,
                'phone'       => $phone,
                'gender'      => $gender,
                'blood_group' => $bg,
                'status'      => 'active', // ✅ MUST EXIST IN DB
                'joined_date' => $joinedDate,
                'address'     => 'Bhubaneswar'
            ]);

            // ✅ Membership
            $plan = $planModels[$i % count($planModels)];

            $membership = Membership::create([
                'member_id'  => $member->id,
                'plan_id'    => $plan->id,
                'start_date' => $joinedDate,
                'end_date'   => (clone $joinedDate)->addDays($plan->duration), // ✅ FIXED
                'status'     => 'active'
            ]);

            // ✅ Payment
            Payment::create([
                'invoice_no'    => Payment::generateInvoiceNo(),
                'member_id'     => $member->id,
                'membership_id' => $membership->id,
                'amount'        => $plan->price,
                'paid_amount'   => $plan->price,
                'payment_method'=> 'cash',
                'status'        => 'paid',
                'paid_date'     => $joinedDate,
                'due_date'      => $joinedDate,
            ]);

            // ✅ Attendance
            for ($d = 0; $d < 5; $d++) {
                $checkIn = now()->subDays(rand(0,30))->setTime(rand(6,10), rand(0,59));

                Attendance::create([
                    'member_id' => $member->id,
                    'check_in'  => $checkIn,
                    'check_out' => (clone $checkIn)->addMinutes(rand(45,120)),
                ]);
            }
        }
    }
}