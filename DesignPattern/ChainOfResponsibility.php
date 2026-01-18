<?php
abstract class Middleware {
    protected ?Middleware $next = null;
    public function setNext(Middleware $middleware) : Middleware
    {
        $this->next = $middleware;
        return $middleware;
    }
    public function handle(array $request){}
}

class AuthMiddleware extends Middleware {

    public function handle(array $request)
    {
        if(!isset($request['user'])){
            echo "Unauthorized Access is Prohibited!<br>";
            exit;
        }
        echo "Auth Passed!<br>";
        $this->next->handle($request);
    }
}

class RoleMiddleware extends Middleware {
    public function handle(array $request)
    {
        if($request['role'] !== 'admin'){
            echo "Admin Access Only!<br>";
            exit;
        }
        echo "Role Confirmed<br>";
        $this->next->handle($request);
    }
}

class DashBoard extends Middleware {
    public function handle(array $request)
    {
        echo "Identity Confrmed";
    }
}