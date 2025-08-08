<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AffiliateController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Gerar código de indicação se não existir
        if (!$user->referral_code) {
            $user->referral_code = $this->generateUniqueReferralCode();
            $user->save();
        }

        $referralLink = url('/register?ref=' . $user->referral_code);
        
        // Buscar indicados
        $referrals = User::where('referred_by', $user->id)
            ->with(['orders' => function($query) {
                $query->where('status', 'delivered');
            }])
            ->get();

        $totalEarnings = $referrals->sum(function($referral) {
            return $referral->orders->sum('total_price') * 0.05; // 5% de comissão
        });

        return view('frontend.affiliate', compact('user', 'referralLink', 'referrals', 'totalEarnings'));
    }

    public function ranking()
    {
        $topReferrers = User::withCount(['referrals as total_referrals'])
            ->with(['referrals.orders' => function($query) {
                $query->where('status', 'delivered');
            }])
            ->having('total_referrals', '>', 0)
            ->orderBy('total_referrals', 'desc')
            ->limit(10)
            ->get()
            ->map(function($user) {
                $totalEarnings = $user->referrals->sum(function($referral) {
                    return $referral->orders->sum('total_price') * 0.05;
                });
                $user->total_earnings = $totalEarnings;
                return $user;
            });

        return view('frontend.affiliate-ranking', compact('topReferrers'));
    }

    public function registerWithReferral(Request $request)
    {
        $referralCode = $request->get('ref');
        
        if ($referralCode) {
            $referrer = User::where('referral_code', $referralCode)->first();
            
            if ($referrer) {
                session(['referral_code' => $referralCode]);
                session(['referrer_id' => $referrer->id]);
            }
        }

        return redirect()->route('register');
    }

    private function generateUniqueReferralCode()
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }

    public function processReferral($newUserId)
    {
        $referrerId = session('referrer_id');
        
        if ($referrerId) {
            $newUser = User::find($newUserId);
            $referrer = User::find($referrerId);
            
            if ($newUser && $referrer) {
                $newUser->referred_by = $referrerId;
                $newUser->save();
                
                // Limpar sessão
                session()->forget(['referral_code', 'referrer_id']);
                
                return true;
            }
        }
        
        return false;
    }

    public function updateReferralStats($orderId)
    {
        $order = \App\Models\Order::with('user')->find($orderId);
        
        if ($order && $order->status === 'delivered' && $order->user && $order->user->referred_by) {
            $referrer = User::find($order->user->referred_by);
            
            if ($referrer) {
                $commission = $order->total_price * 0.05; // 5% de comissão
                $referrer->referral_points += $commission;
                $referrer->total_referrals = User::where('referred_by', $referrer->id)->count();
                $referrer->save();
            }
        }
    }
}

