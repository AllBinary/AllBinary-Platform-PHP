<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class QuoteHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_QuoteHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_QuoteHelperFactory) {
            return;
        }
        self::$jci_QuoteHelperFactory = true;
    }

    public function initFields_QuoteHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_QuoteHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_QuoteHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\QuoteHelper())->jinit_QuoteHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69309) {
            $jcN69309 = \JR::caught($jxN69309);
            if (($jcN69309 instanceof \java\lang\Exception)) {
                $e = $jcN69309;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69309;
            }
        }
    }
}

\admin\taghelpers\QuoteHelperFactory::jclinit();

