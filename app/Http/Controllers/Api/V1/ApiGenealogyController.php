<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Services\BinaryTreeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiGenealogyController extends Controller
{
    public function __construct(
        protected BinaryTreeService $binaryTreeService
    ) {}

    public function binaryTree(Request $request): JsonResponse
    {
        $member = $request->user()->member;
        $rootCode = $request->query('root');

        $rootMember = $member;
        if ($rootCode) {
            $target = Member::where('member_code', $rootCode)->first();
            if ($target) {
                $rootMember = $target;
            }
        }

        $depth = min(5, (int) $request->query('depth', 3));
        $tree = $this->binaryTreeService->getTreeData($rootMember, $depth);

        return response()->json([
            'success' => true,
            'tree' => $tree,
        ]);
    }
}
