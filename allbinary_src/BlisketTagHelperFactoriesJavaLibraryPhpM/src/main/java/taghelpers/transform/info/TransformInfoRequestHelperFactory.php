<?php
// Generated Code Do Not Modify
namespace taghelpers\transform\info;

class TransformInfoRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_TransformInfoRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoRequestHelperFactory) {
            return;
        }
        self::$jci_TransformInfoRequestHelperFactory = true;
    }

    public function initFields_TransformInfoRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TransformInfoRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_TransformInfoRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \taghelpers\transform\info\TransformInfoRequestHelper())->jinit_TransformInfoRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68756) {
            $jcN68756 = \JR::caught($jxN68756);
            if (($jcN68756 instanceof \java\lang\Exception)) {
                $e = $jcN68756;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68756;
            }
        }
    }
}

\taghelpers\transform\info\TransformInfoRequestHelperFactory::jclinit();

