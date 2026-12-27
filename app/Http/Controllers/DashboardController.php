<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Send each user to the dashboard that matches their role. */
    public function index(Request $request): RedirectResponse
    {
        return match ($request->user()->role) {
            'admin'  => redirect()->route('admin.dashboard'),
            'seller' => redirect()->route('seller.dashboard'),
            'buyer'  => redirect()->route('buyer.dashboard'),
            default  => redirect()->route('home'),
        };
    }

    public function admin(): View
    {
        return view('dashboard.admin', [
            // Sample data except the user count, until the listings and orders modules are built.
            'stats' => [
                ['Total users', number_format(User::count()), 'users', ['+8.2%', 'vs last month'], 'up'],
                ['Active listings', '3,214', 'tag', ['+6.1%', 'vs last month'], 'up'],
                ['Orders this month', '1,086', 'bag', ['+12.6%', 'vs last month'], 'up'],
                ['Platform revenue', 'Rs 2,48,600', 'wallet', ['-3.4%', 'vs last month'], 'down'],
            ],
            'revenue' => [['Jan', 1.1], ['Feb', 1.4], ['Mar', 1.2], ['Apr', 1.7], ['May', 1.5], ['Jun', 1.9], ['Jul', 1.6], ['Aug', 2.1], ['Sep', 1.8], ['Oct', 2.2], ['Nov', 2.8], ['Dec', 2.0]],
            'pending' => [
                ['SG', 'Sita Gurung', 'KYC verification · 5 min ago'],
                ['RK', 'Rohan KC', 'New listing · 18 min ago'],
                ['PS', 'Priya Shrestha', 'Reported item · 1 hr ago'],
                ['NM', 'Nabin Magar', 'KYC verification · 2 hr ago'],
            ],
            'orders' => [
                ['#SB-10482', 'Samsung Galaxy S21', 'Anisha Rai', 'Bikash Thapa', 'Rs 42,000', 'Shipped'],
                ['#SB-10481', 'iPhone 12 (64GB)', 'Aarav Sharma', 'Rohan KC', 'Rs 58,500', 'Delivered'],
                ['#SB-10480', 'HP Pavilion 15', 'Kriti Joshi', 'Sita Gurung', 'Rs 46,200', 'Pending'],
                ['#SB-10479', 'Dell Inspiron 14', 'Nabin Magar', 'Priya Shrestha', 'Rs 24,000', 'Cancelled'],
            ],
        ]);
    }

    public function seller(): View
    {
        return view('dashboard.seller', [
            'stats' => [
                ['Total earnings', 'Rs 86,400', 'wallet', ['+14.2%', 'vs last month'], 'up'],
                ['Active listings', '18', 'tag', ['+3', 'new this week'], 'up'],
                ['Pending orders', '5', 'bag', '2 need shipping today', 'plain'],
                ['Store rating', '4.8', 'star', ['+0.2', 'from 124 reviews'], 'up'],
            ],
            'sales' => [['Mon', 6], ['Tue', 10], ['Wed', 7], ['Thu', 13], ['Fri', 9], ['Sat', 18], ['Sun', 11]],
            'messages' => [
                ['AR', 'Anisha Rai', 'Is the phone still available?', '2m', true],
                ['AS', 'Aarav Sharma', 'Can you do Rs 40,000?', '15m', true],
                ['KJ', 'Kriti Joshi', 'Thanks, received the laptop!', '1h', true],
                ['RK', 'Rohan KC', 'Where can we meet?', '3h', false],
            ],
            'orders' => [
                ['Samsung Galaxy S21', 'Phones', 'Anisha Rai', 'Rs 42,000', '6 Dec 2026', 'To ship'],
                ['HP Pavilion 15', 'Laptops', 'Kriti Joshi', 'Rs 58,500', '5 Dec 2026', 'Delivered'],
                ['iPhone 12', 'Phones', 'Aarav Sharma', 'Rs 65,000', '3 Dec 2026', 'Shipped'],
            ],
        ]);
    }

    public function buyer(): View
    {
        return view('dashboard.buyer', [
            'stats' => [
                ['Orders placed', '14', 'bag', 'since you joined', 'plain'],
                ['In transit', '2', 'truck', 'arriving this week', 'plain'],
                ['Wishlist', '23', 'heart', '5 price drops today', 'plain'],
                ['Money saved', 'Rs 18,200', 'wallet', ['+Rs 2,400', 'vs last month'], 'up'],
            ],
            'steps' => [
                ['Ordered', '2 Dec', 'done'],
                ['Packed', '3 Dec', 'done'],
                ['Shipped', '5 Dec', 'now'],
                ['Delivered', 'Expected 9 Dec', 'todo'],
            ],
            'drops' => [
                ['Samsung Galaxy S21', 'Rs 48,000', 'Rs 56,000', '-15%'],
                ['Dell Inspiron 14', 'Rs 40,500', 'Rs 46,000', '-12%'],
                ['OnePlus 9 Pro', 'Rs 44,000', 'Rs 49,500', '-11%'],
            ],
            'recommended' => [
                ['MacBook Air M1 (2020)', 'Rs 1,05,000', 'Kathmandu · 2h ago', 'Like new'],
                ['Samsung Galaxy A52', 'Rs 31,500', 'Lalitpur · 4h ago', 'Good'],
                ['Lenovo ThinkPad T480', 'Rs 48,000', 'Bhaktapur · 1d ago', 'Good'],
                ['iPhone 12 (64GB)', 'Rs 65,000', 'Kathmandu · 2d ago', 'Like new'],
            ],
        ]);
    }
}
