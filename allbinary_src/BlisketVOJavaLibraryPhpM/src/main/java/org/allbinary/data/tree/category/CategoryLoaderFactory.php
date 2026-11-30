<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\category;

class CategoryLoaderFactory extends \java\lang\Object_ {
    public static $jci_CategoryLoaderFactory = false;

    public static function jclinit() {
        if (self::$jci_CategoryLoaderFactory) {
            return;
        }
        self::$jci_CategoryLoaderFactory = true;
    }

    public function initFields_CategoryLoaderFactory() {
        return $this;
    }
    public function jinit_CategoryLoaderFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CategoryLoaderFactory();
        return $this;
    }
    public static function getInstance_1($categoryFactoryInterface) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        try {
            return (new \org\allbinary\data\tree\category\CategoryLoader())->jinit_CategoryLoader_1($categoryFactoryInterface);
        } catch (\Throwable $jxN68862) {
            $jcN68862 = \JR::caught($jxN68862);
            if (($jcN68862 instanceof \java\lang\Exception)) {
                $e = $jcN68862;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $logUtil->put_4($commonStrings->EXCEPTION, 'CategoryNodeFactory', $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68862;
            }
        }
    }
}

\org\allbinary\data\tree\category\CategoryLoaderFactory::jclinit();

