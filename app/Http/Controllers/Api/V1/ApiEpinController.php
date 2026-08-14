<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Epin;
use App\Models\Member;
use App\Services\EpinService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiEpinController extends Controller
{
    public function __construct(
        protected EpinService $epinService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $member = $request->user()->member;
        $epins = $member->epins()->with('package')->orderBy('id', 'desc')->paginate(20);

        return response()->json([
            'success' => true,
            'epins' => $epins,
        ]);
    }

    public function transfer(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'epin_code' => ['required', 'string'],
            'recipient_code' => ['required', 'string'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $from = $request->user()->member;
        $to = Member::where('member_code', $validated['recipient_code'])
            ->orWhereHas('user', fn($q) => $q->where('username', $validated['recipient_code']))
            ->first();

        if (!$to) {
            return response()->json(['success' => false, 'message' => 'Recipient not found.'], 404);
        }

        $epin = Epin::where('code', $validated['epin_code'])->where('owner_id', $from->id)->first();
        if (!$epin) {
            return response()->json(['success' => false, 'message' => 'E-PIN not found or not owned by you.'], 404);
        }

        try {
            $this->epinService->transferEpin($epin, $from, $to, $validated['remarks'] ?? null);
            return response()->json([
                'success' => true,
                'message' => "E-PIN transferred to {$to->member_code} successfully.",
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
