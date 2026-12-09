<?php
namespace App\Services\Setting;

use App\Models\Currier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CurrierService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $data['currier'] = Currier::where('deleted', Currier::DELETED_NO)
            ->orderByDesc('status')
            ->latest('id')
            ->first();

        return $data;
    }

    public function update($request) {
        $validator = Validator::make($request->all(), [
            'currier_url' => ['required', 'url', 'max:255'],
            'currier_api' => ['required', 'string', 'max:255'],
            'currier_key' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:' . Currier::STATUS_ACTIVE . ',' . Currier::STATUS_INACTIVE],
        ], [
            'currier_url.required' => 'Courier URL is required.',
            'currier_url.url' => 'Please enter a valid courier URL.',
            'currier_api.required' => 'API key is required.',
            'currier_key.required' => 'Secret key is required.',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        if ($request->id) {
            $currier = Currier::where('id', $request->id)
                ->where('deleted', Currier::DELETED_NO)
                ->first();

            if (! $currier) {
                throw new \Exception('Courier configuration not found.');
            }

            $currier->updated_at = now();
            $currier->updated_by = Auth::user()->id;
        } else {
            $currier             = new Currier();
            $currier->created_at = now();
            $currier->created_by = Auth::user()->id;
        }

        $currier->currier_url = rtrim(trim((string) $request->currier_url), '/');
        $currier->currier_api = trim((string) $request->currier_api);
        $currier->currier_key = trim((string) $request->currier_key);
        $currier->status      = (int) $request->status;
        $currier->save();

        if ((int) $currier->status === Currier::STATUS_ACTIVE) {
            Currier::where('deleted', Currier::DELETED_NO)
                ->where('id', '!=', $currier->id)
                ->update([
                    'status' => Currier::STATUS_INACTIVE,
                    'updated_at' => now(),
                    'updated_by' => Auth::id(),
                ]);
        }

        return $currier;
    }
}
