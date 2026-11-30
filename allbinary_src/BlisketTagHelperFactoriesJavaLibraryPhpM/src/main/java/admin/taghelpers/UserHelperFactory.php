<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class UserHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_UserHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_UserHelperFactory) {
            return;
        }
        self::$jci_UserHelperFactory = true;
    }

    public function initFields_UserHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_UserHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_UserHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\UserHelper())->jinit_UserHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN85219) {
            $jcN85219 = \JR::caught($jxN85219);
            if (($jcN85219 instanceof \java\lang\Exception)) {
                $e = $jcN85219;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN85219;
            }
        }
    }
}

\admin\taghelpers\UserHelperFactory::jclinit();

