<?php

namespace App\Modules\DashboardManagement\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\DashboardManagement\Models\ShareClick;
use App\Modules\DashboardManagement\Models\ShareHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShareController extends Controller
{
    public function generateShareLink(Request $request)
    {
        $token = Str::random(16);

        ShareHistory::create([
            'entity_type' => $request->entity_type,
            'entity_id' => $request->entity_id,
            'platform' => $request->platform,
            'share_token' => $token,
            'page_url' => $request->page_url ?? url()->previous(),
            'ip_address' => $request->ip(),
            'device_type' => $this->detectDevice($request->userAgent()),
            'user_agent' => $request->userAgent(),
        ]);

        $shareUrl = route('share.track', $token);

        return response()->json(['share_url' => $shareUrl]);
    }

    public function trackClick(Request $request, $token)
    {
        $share = ShareHistory::where('share_token', $token)->first();

        if ($share) {
            $share->increment('click_count');

            ShareClick::create([
                'share_history_id' => $share->id,
                'ip_address' => $request->ip(),
                'device_type' => $this->detectDevice($request->userAgent()),
                'user_agent' => $request->userAgent(),
                'referrer' => $request->header('referer'),
            ]);

            return redirect($share->page_url);
        }

        return redirect('/');
    }

    private function detectDevice($userAgent)
    {
        if (preg_match('/mobile|android|iphone|ipod|blackberry|iemobile|opera mini/i', $userAgent)) {
            return 'mobile';
        }
        if (preg_match('/tablet|ipad|playbook|silk/i', $userAgent)) {
            return 'tablet';
        }

        return 'desktop';
    }
}
