<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\proxy;

class InterfaceCastProxy extends \java\lang\Object_ implements \java\lang\reflect\InvocationHandler {
    public $anyType = null;
    public static $jci_InterfaceCastProxy = false;

    public static function jclinit() {
        if (self::$jci_InterfaceCastProxy) {
            return;
        }
        self::$jci_InterfaceCastProxy = true;
    }

    public function initFields_InterfaceCastProxy() {
        return $this;
    }
    public function jinit_InterfaceCastProxy_1($anyType) {
        $this->jinit_Object_0();
        $this->initFields_InterfaceCastProxy();
        $this->anyType = $anyType;
        return $this;
    }
    public static function newInstance_1($anyType) {
        return \java\lang\reflect\Proxy::newProxyInstance_3(\JR::getClass($anyType)->getClassLoader_0(), \JR::getClass($anyType)->getInterfaces_0(), (new \org\allbinary\logic\java\proxy\InterfaceCastProxy())->jinit_InterfaceCastProxy_1($anyType));
    }
    public function invoke_3($proxyObject, $proxyMethod, $proxyArgs) {
        $methodName = $proxyMethod->getName_0();
        $realMethod = \JR::getClass($this->anyType)->getMethod_2($methodName, $proxyMethod->getParameterTypes_0());
        if ((!$realMethod->isAccessible_0())) {
            $realMethod->setAccessible_1(true);
        }
        return $proxyMethod->invoke_2($this->anyType, $proxyArgs);
    }
}

\org\allbinary\logic\java\proxy\InterfaceCastProxy::jclinit();

