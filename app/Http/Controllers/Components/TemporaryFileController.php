<?php

declare(strict_types=1);

namespace App\Http\Controllers\Components;

use App\Services\TemporaryFileService;
use Illuminate\Http\Request;

class TemporaryFileController
{
    public function store(Request $request)
    {
        $request->validate([
            'filepond' => 'required|file|mimes:jpg,jpeg,png,gif,webp',
        ]);

        $extension = strtolower($request->file('filepond')->getClientOriginalExtension());
        abort_unless(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true), 422);

        $data = (new TemporaryFileService())->store($request);

        return response()->json($data, 200);
    }

  public function destroy($folder)
  {
      abort_unless(preg_match('/^[a-f0-9]+-[0-9]+$/', $folder) === 1, 404);

      (new TemporaryFileService())->delete($folder);

      return response()->json('Deleted Successfully', 200);
  }
}
