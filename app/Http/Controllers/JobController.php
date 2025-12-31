<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\JobService;

class JobController extends Controller
{
    public function index(Request $request, JobService $jobService) {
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
