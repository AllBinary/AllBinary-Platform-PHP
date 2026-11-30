<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\request;

class RequestData extends \java\lang\Object_ {
    public static $jci_RequestData = false;
    public static $REQUEST = 'REQUESTDATA_REQUEST';
    public static $PARAMETER = 'REQUESTDATA_PARAMETER';
    public static $VIEWS = 'REQUESTDATA_VIEWS';
    public static $VISITORS = 'REQUESTDATA_VISITORS';

    public static function jclinit() {
        if (self::$jci_RequestData) {
            return;
        }
        self::$jci_RequestData = true;
    }

    public function initFields_RequestData() {
        return $this;
    }
    public function jinit_RequestData_0() {
        $this->jinit_Object_0();
        $this->initFields_RequestData();
        return $this;
    }
}

\org\allbinary\logic\communication\http\request\RequestData::jclinit();

