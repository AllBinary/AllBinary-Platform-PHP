<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http;

class AcceptableResponseFactory extends \java\lang\Object_ {
    public $HTML = null;
    public $WML = null;
    public $VXML = null;
    public static $jci_AcceptableResponseFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AcceptableResponseFactory) {
            return;
        }
        self::$jci_AcceptableResponseFactory = true;
        self::$instance = (new \org\allbinary\logic\communication\http\AcceptableResponseFactory())->jinit_AcceptableResponseFactory_0();
    }

    public function initFields_AcceptableResponseFactory() {
        $this->HTML = (new \org\allbinary\logic\communication\http\AcceptableResponse())->jinit_AcceptableResponse_3('text/html', 'html', 0);
        $this->WML = (new \org\allbinary\logic\communication\http\AcceptableResponse())->jinit_AcceptableResponse_3('text/wml', 'wml', 1);
        $this->VXML = (new \org\allbinary\logic\communication\http\AcceptableResponse())->jinit_AcceptableResponse_3('text/vxml', 'vxml', 2);
        return $this;
    }

    public function jinit_AcceptableResponseFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_AcceptableResponseFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\communication\http\AcceptableResponseFactory::jclinit();

