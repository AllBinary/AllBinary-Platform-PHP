<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class AdminConfigurationHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_AdminConfigurationHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_AdminConfigurationHelperFactory) {
            return;
        }
        self::$jci_AdminConfigurationHelperFactory = true;
    }

    public function initFields_AdminConfigurationHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AdminConfigurationHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_AdminConfigurationHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\AdminConfigurationHelper())->jinit_AdminConfigurationHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68511) {
            $jcN68511 = \JR::caught($jxN68511);
            if (($jcN68511 instanceof \java\lang\Exception)) {
                $e = $jcN68511;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68511;
            }
        }
    }
}

\admin\taghelpers\AdminConfigurationHelperFactory::jclinit();

