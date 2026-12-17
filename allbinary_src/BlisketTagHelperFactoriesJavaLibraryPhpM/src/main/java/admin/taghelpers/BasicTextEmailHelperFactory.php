<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasicTextEmailHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_BasicTextEmailHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_BasicTextEmailHelperFactory) {
            return;
        }
        self::$jci_BasicTextEmailHelperFactory = true;
    }

    public function initFields_BasicTextEmailHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicTextEmailHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_BasicTextEmailHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\BasicTextEmailHelper())->jinit_BasicTextEmailHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68480) {
            $jcN68480 = \JR::caught($jxN68480);
            if (($jcN68480 instanceof \java\lang\Exception)) {
                $e = $jcN68480;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68480;
            }
        }
    }
}

\admin\taghelpers\BasicTextEmailHelperFactory::jclinit();

