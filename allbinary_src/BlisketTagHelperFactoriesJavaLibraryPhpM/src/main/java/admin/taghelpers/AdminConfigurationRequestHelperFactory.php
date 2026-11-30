<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class AdminConfigurationRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_AdminConfigurationRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_AdminConfigurationRequestHelperFactory) {
            return;
        }
        self::$jci_AdminConfigurationRequestHelperFactory = true;
    }

    public function initFields_AdminConfigurationRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AdminConfigurationRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_AdminConfigurationRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\AdminConfigurationRequestHelper())->jinit_AdminConfigurationRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68527) {
            $jcN68527 = \JR::caught($jxN68527);
            if (($jcN68527 instanceof \java\lang\Exception)) {
                $e = $jcN68527;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68527;
            }
        }
    }
}

\admin\taghelpers\AdminConfigurationRequestHelperFactory::jclinit();

