<?php

use Illuminate\Http\UploadedFile;
use App\Jobs\SendMailJob;
use App\Models\DemandAwc;

function uploadFile(?UploadedFile $file, string $file_path): ?string
{
    if ($file instanceof UploadedFile) {
        return $file->store($file_path, 'public');
    }

    return null;
}
function SendEmail($data)
{
    SendMailJob::dispatch($data)->delay(now()->addSeconds(5));

    // Mail::to($data['email'])->send(new SendEmail($data));
}

function totalDemandQuantity($id)
{

    return DemandAwc::where('demand_id', $id)
        ->selectRaw('SUM(CAST(hcm AS UNSIGNED)) as total_hcm, SUM(CAST(thr AS UNSIGNED)) as total_thr')
        ->first();
}
