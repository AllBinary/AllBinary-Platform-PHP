<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class QuoteRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_QuoteRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_QuoteRequestHelperFactory) {
            return;
        }
        self::$jci_QuoteRequestHelperFactory = true;
    }

    public function initFields_QuoteRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_QuoteRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_QuoteRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\QuoteRequestHelper())->jinit_QuoteRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69476) {
            $jcN69476 = \JR::caught($jxN69476);
            if (($jcN69476 instanceof \java\lang\Exception)) {
                $e = $jcN69476;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69476;
            }
        }
    }
}

\admin\taghelpers\QuoteRequestHelperFactory::jclinit();

