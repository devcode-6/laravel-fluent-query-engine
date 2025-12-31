<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\JobService;
use App\Rules\ValidAbn;

class JobController extends Controller
{
    public function index(Request $request, JobService $jobService) {

        $request->validate([
            'abn' => ['required', new ValidAbn()],
        ]);

        $includes = $request->input('include', []);
        $filters = $request->input('filter', []);
        $page = $request->input('page');

        $jobService->includes($includes)->filters($filters);

        if($page !== null) {
            $jobService->page((int) $page);
        }

        $data = $jobService->fetch();

        return response()->json($data);
    }
}
