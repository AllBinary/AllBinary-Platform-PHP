<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class InitHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_InitHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_InitHelperFactory) {
            return;
        }
        self::$jci_InitHelperFactory = true;
    }

    public function initFields_InitHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_InitHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_InitHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\InitHelper())->jinit_InitHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68517) {
            $jcN68517 = \JR::caught($jxN68517);
            if (($jcN68517 instanceof \java\lang\Exception)) {
                $e = $jcN68517;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68517;
            }
        }
    }
}

\admin\taghelpers\InitHelperFactory::jclinit();

