<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Purchase;
use App\Models\Worker;

class CheckIncompleteWork
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Skip validation for authentication routes and API endpoints
        if ($request->is('login') || $request->is('register') || $request->is('password/*') || 
            $request->is('api/*') || $request->is('health') || $request->is('lookups/*')) {
            return $next($request);
        }

        // Skip for AJAX requests that are just fetching data
        if ($request->ajax() && $request->isMethod('GET')) {
            return $next($request);
        }

        // Check for incomplete work and add to session for dashboard display
        $incompleteWork = $this->checkForIncompleteWork();
        
        if (!empty($incompleteWork)) {
            // Store incomplete work in session for dashboard display
            session()->flash('incomplete_work', $incompleteWork);
            
            // Only show warning message on dashboard, don't redirect
            if ($request->is('dashboard')) {
                session()->flash('warning', 'يوجد أعمال غير مكتملة تحتاج إلى متابعة');
            }
        }

        return $next($request);
    }

    /**
     * Check for incomplete work in the system
     *
     * @return array
     */
    private function checkForIncompleteWork(): array
    {
        $incompleteWork = [];

        // Check for orders in production or ready for delivery
        $incompleteOrders = Order::whereIn('status', ['in_production', 'ready_for_delivery'])
            ->count();
        
        if ($incompleteOrders > 0) {
            $incompleteWork['orders'] = [
                'count' => $incompleteOrders,
                'message' => "يوجد {$incompleteOrders} طلب غير مكتمل"
            ];
        }

        // Check for pending purchases
        $incompletePurchases = Purchase::where('status', 'pending')
            ->count();
        
        if ($incompletePurchases > 0) {
            $incompleteWork['purchases'] = [
                'count' => $incompletePurchases,
                'message' => "يوجد {$incompletePurchases} مشتريات معلقة"
            ];
        }

        // Check for inactive workers (might need attention)
        $inactiveWorkers = Worker::where('is_active', false)
            ->count();
        
        if ($inactiveWorkers > 0) {
            $incompleteWork['workers'] = [
                'count' => $inactiveWorkers,
                'message' => "يوجد {$inactiveWorkers} عامل غير نشط"
            ];
        }

        return $incompleteWork;
    }
}