<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class DebugLivewireSignature
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (str_contains($request->path(), 'upload-file')) {
            // Log for debugging
            Log::info('Livewire Upload Intercepted', ['url' => $request->url(), 'query' => $request->query()]);
            
            // Rebuild the query string to ONLY include expected Livewire parameters
            // This prevents Cloudflare or WAFs from breaking the signature with injected params
            $cleanQuery = [];
            if ($request->has('expires')) {
                $cleanQuery['expires'] = $request->query('expires');
            }
            if ($request->has('signature')) {
                $cleanQuery['signature'] = $request->query('signature');
            }
            
            // Overwrite the query bag so hasValidSignature() reads only the clean params
            $request->query->replace($cleanQuery);
            $request->server->set('QUERY_STRING', http_build_query($cleanQuery));
        }
        return $next($request);
    }
}
