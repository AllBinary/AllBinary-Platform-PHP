<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class CategoryRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_CategoryRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_CategoryRequestHelperFactory) {
            return;
        }
        self::$jci_CategoryRequestHelperFactory = true;
    }

    public function initFields_CategoryRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CategoryRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_CategoryRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\CategoryRequestHelper())->jinit_CategoryRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68934) {
            $jcN68934 = \JR::caught($jxN68934);
            if (($jcN68934 instanceof \java\lang\Exception)) {
                $e = $jcN68934;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68934;
            }
        }
    }
}

\admin\taghelpers\CategoryRequestHelperFactory::jclinit();

