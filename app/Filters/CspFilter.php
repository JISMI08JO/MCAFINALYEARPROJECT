<?php
    namespace App\Filters;
    
    use CodeIgniter\HTTP\RequestInterface;
    use CodeIgniter\HTTP\ResponseInterface;
    use CodeIgniter\Filters\FilterInterface;
    use Config\App;
    class CspFilter implements FilterInterface
    {
      public function before(RequestInterface $request, $arguments = null)
    {
        $config = config(App::class);
        if ($config->enabled == 'true') {
        $nonce = NONCE;
        $csp = "default-src 'self'; script-src 'self' 'nonce-$nonce' https://code.jquery.com https://www.gstatic.com https://ajax.googleapis.com https://maxcdn.bootstrapcdn.com https://www.google.com https://cdnjs.cloudflare.com https://www.google.com/recaptcha/ https://www.gstatic.com/recaptcha/; style-src 'self' 'nonce-$nonce' 'unsafe-inline' https://code.jquery.com https://maxcdn.bootstrapcdn.com https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.googleapis.com https://maxcdn.bootstrapcdn.com https://cdnjs.cloudflare.com https://fonts.gstatic.com; img-src 'self' data: https://www.google.com https://www.gstatic.com; connect-src 'self'; frame-src 'self' https://www.google.com/recaptcha/; object-src 'none';";
        header('Content-Security-Policy: ' . $csp);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
        {
            
        }
    }
     