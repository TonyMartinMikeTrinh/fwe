<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

/**
 * Einfacher CORS-Filter für die FlightMeet-REST-API (/api/*).
 *
 * In der Entwicklung wird ohnehin der Vite-Proxy genutzt (gleiche Origin),
 * dieser Filter erlaubt aber auch direkten Cross-Origin-Zugriff und
 * beantwortet Preflight-Anfragen (OPTIONS).
 */
class ApiCors implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $response = Services::response();
        $this->setzeHeader($response);

        // Preflight (OPTIONS) sofort mit 200 beantworten
        if (strtoupper($request->getMethod()) === 'OPTIONS') {
            return $response->setStatusCode(200)->setBody('');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $this->setzeHeader($response);
    }

    private function setzeHeader(ResponseInterface $response): void
    {
        $response->setHeader('Access-Control-Allow-Origin', '*');
        $response->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
        $response->setHeader('Access-Control-Max-Age', '3600');
    }
}
