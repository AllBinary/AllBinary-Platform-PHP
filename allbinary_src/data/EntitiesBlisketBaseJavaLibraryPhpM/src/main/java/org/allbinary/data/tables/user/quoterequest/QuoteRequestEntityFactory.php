<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables\user\quoterequest;

class QuoteRequestEntityFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_QuoteRequestEntityFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_QuoteRequestEntityFactory) {
            return;
        }
        self::$jci_QuoteRequestEntityFactory = true;
        self::$instance = (new \org\allbinary\data\tables\user\quoterequest\QuoteRequestEntityFactory())->jinit_QuoteRequestEntityFactory_0();
    }

    public function initFields_QuoteRequestEntityFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_QuoteRequestEntityFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_QuoteRequestEntityFactory();
        return $this;
    }
    public function getQuoteRequestEntityInstance_0() {
        try {
            return (new \org\allbinary\data\tables\user\quoterequest\QuoteRequestEntity())->jinit_QuoteRequestEntity_0();
        } catch (\Throwable $jxN71300) {
            $jcN71300 = \JR::caught($jxN71300);
            if (($jcN71300 instanceof \java\lang\Exception)) {
                $e = $jcN71300;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN71300;
            }
        }
    }
}

\org\allbinary\data\tables\user\quoterequest\QuoteRequestEntityFactory::jclinit();

