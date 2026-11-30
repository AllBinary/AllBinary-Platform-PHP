<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfoHttpFactory extends \java\lang\Object_ {
    public static $jci_TransformInfoHttpFactory = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoHttpFactory) {
            return;
        }
        self::$jci_TransformInfoHttpFactory = true;
    }

    public function initFields_TransformInfoHttpFactory() {
        return $this;
    }
    public function jinit_TransformInfoHttpFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoHttpFactory();
        return $this;
    }
    public static function getInstance_2($propertiesHashMap, $pageContext) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            $weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($propertiesHashMap, $pageContext);
            if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($weblisketSession->getStoreName_0()))) {
                $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($weblisketSession->getStoreName_0());
                if (($storeFrontInterface !== null)) {
                    return (new \org\allbinary\logic\visual\transform\info\TransformInfoHttpStore())->jinit_TransformInfoHttpStore_3($storeFrontInterface, $propertiesHashMap, $pageContext);
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No StoreFront with: ' . \JR::s($weblisketSession->getStoreName_0()))));
                }
            } else {
                return (new \org\allbinary\logic\visual\transform\info\TransformInfoHttpContext())->jinit_TransformInfoHttpContext_2($propertiesHashMap, $pageContext);
            }
        } catch (\Throwable $jxN71635) {
            $jcN71635 = \JR::caught($jxN71635);
            if (($jcN71635 instanceof \java\lang\Exception)) {
                $e = $jcN71635;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $logUtil->put_4($commonStrings->EXCEPTION, 'TransformInfoFactory', $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71635;
            }
        }
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfoHttpFactory::jclinit();

