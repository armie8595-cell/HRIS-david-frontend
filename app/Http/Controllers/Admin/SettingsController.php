<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'app_name'               => config('app.name'),
            'app_timezone'           => config('app.timezone'),
            'mail_driver'            => config('mail.default'),
            'mail_host'              => config('mail.mailers.smtp.host'),
            'mail_port'              => config('mail.mailers.smtp.port'),
            'mail_from_address'      => config('mail.from.address'),
            'mail_from_name'         => config('mail.from.name'),
        ];
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'app_name'     => 'required|string|max:100',
            'app_timezone' => 'required|string',
        ]);

        // Write to .env
        $this->setEnvValue('APP_NAME', '"' . $data['app_name'] . '"');
        $this->setEnvValue('APP_TIMEZONE', $data['app_timezone']);

        Artisan::call('config:clear');

        return back()->with('success', 'Settings saved successfully.');
    }

    private function setEnvValue(string $key, string $value): void
    {
        $path    = base_path('.env');
        $content = file_get_contents($path);
        $pattern = "/^{$key}=.*/m";

        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, "{$key}={$value}", $content);
        } else {
            $content .= "\n{$key}={$value}";
        }

        file_put_contents($path, $content);
    }
}
