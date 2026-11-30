<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class PermissionItemsRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_PermissionItemsRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_PermissionItemsRequestHelperFactory) {
            return;
        }
        self::$jci_PermissionItemsRequestHelperFactory = true;
    }

    public function initFields_PermissionItemsRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PermissionItemsRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_PermissionItemsRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\PermissionItemsRequestHelper())->jinit_PermissionItemsRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68768) {
            $jcN68768 = \JR::caught($jxN68768);
            if (($jcN68768 instanceof \java\lang\Exception)) {
                $e = $jcN68768;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68768;
            }
        }
    }
}

\admin\taghelpers\PermissionItemsRequestHelperFactory::jclinit();

