<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\quoterequest;

class QuoteRequestData extends \java\lang\Object_ {
    public $ID = null;
    public $PROJECT_INFO = null;
    public $CUSTOMER_COMMENTS = null;
    public $BUDGET = null;
    public $TIMEFRAME = null;
    public $COMMENTS = null;
    public static $jci_QuoteRequestData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_QuoteRequestData) {
            return;
        }
        self::$jci_QuoteRequestData = true;
        self::$instance = (new \org\allbinary\business\quoterequest\QuoteRequestData())->jinit_QuoteRequestData_0();
    }

    public function initFields_QuoteRequestData() {
        $this->ID = 'QUOTEREQUEST_ID';
        $this->PROJECT_INFO = 'QUOTEREQUEST_PROJECT_INFO';
        $this->CUSTOMER_COMMENTS = 'QUOTEREQUEST_CUSTOMER_COMMENTS';
        $this->BUDGET = 'QUOTEREQUEST_BUDGET';
        $this->TIMEFRAME = 'QUOTEREQUEST_TIMEFRAME';
        $this->COMMENTS = 'QUOTEREQUEST_COMMENTS';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_QuoteRequestData_0() {
        $this->jinit_Object_0();
        $this->initFields_QuoteRequestData();
        return $this;
    }
}

\org\allbinary\business\quoterequest\QuoteRequestData::jclinit();

