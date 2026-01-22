<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DynamicUrl
{
  /**
   * Handle an incoming request.
   *
   * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
   */
  public function handle(Request $request, Closure $next): Response
  {
    // Get the actual host from request
    $scheme = $request->getScheme();
    $host = $request->getHost();
    $port = $request->getPort();

    // Build root URL dynamically
    $rootUrl = $scheme . '://' . $host;

    // Add port if not default
    if (($scheme === 'http' && $port != 80) || ($scheme === 'https' && $port != 443)) {
      $rootUrl .= ':' . $port;
    }

    // Set the root URL dynamically
    app('url')->forceRootUrl($rootUrl);

    return $next($request);
  }
}
