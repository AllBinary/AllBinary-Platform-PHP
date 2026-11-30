<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\properties\root\store\theme;

class RootStoreThemeCategoryPropertiesFactory extends \java\lang\Object_ implements \org\allbinary\business\category\properties\CategoryPropertiesFactoryInterface {
    public $logUtil = null;
    public $categoryPropertiesInterface = null;
    public static $jci_RootStoreThemeCategoryPropertiesFactory = false;

    public static function jclinit() {
        if (self::$jci_RootStoreThemeCategoryPropertiesFactory) {
            return;
        }
        self::$jci_RootStoreThemeCategoryPropertiesFactory = true;
    }

    public function initFields_RootStoreThemeCategoryPropertiesFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_RootStoreThemeCategoryPropertiesFactory_1($transformInfoInterface) {
        $this->jinit_Object_0();
        $this->initFields_RootStoreThemeCategoryPropertiesFactory();
        $this->categoryPropertiesInterface = (new \org\allbinary\business\category\properties\root\store\theme\RootStoreThemeCategoryProperties())->jinit_RootStoreThemeCategoryProperties_1($transformInfoInterface);
        return $this;
    }
    public function jinit_RootStoreThemeCategoryPropertiesFactory_2_TransformInfoInterface_AbPath($transformInfoInterface, $abPath) {
        $this->jinit_Object_0();
        $this->initFields_RootStoreThemeCategoryPropertiesFactory();
        $this->categoryPropertiesInterface = (new \org\allbinary\business\category\properties\root\store\theme\RootStoreThemeCategoryProperties())->jinit_RootStoreThemeCategoryProperties_2($transformInfoInterface, $abPath);
        return $this;
    }
    public function jinit_RootStoreThemeCategoryPropertiesFactory_2_TransformInfoInterface_Node($transformInfoInterface, $node) {
        $this->jinit_Object_0();
        $this->initFields_RootStoreThemeCategoryPropertiesFactory();
        $this->categoryPropertiesInterface = (new \org\allbinary\business\category\properties\root\store\theme\RootStoreThemeCategoryProperties())->jinit_RootStoreThemeCategoryProperties_2($transformInfoInterface, $node);
        return $this;
    }
    public function jinit_RootStoreThemeCategoryPropertiesFactory_2_TransformInfoInterface_HashMap($transformInfoInterface, $categoryPropertiesHashMap) {
        $this->jinit_Object_0();
        $this->initFields_RootStoreThemeCategoryPropertiesFactory();
        $this->categoryPropertiesInterface = (new \org\allbinary\business\category\properties\root\store\theme\RootStoreThemeCategoryProperties())->jinit_RootStoreThemeCategoryProperties_2($transformInfoInterface, $categoryPropertiesHashMap);
        return $this;
    }
    public function getInstance_0() {
        try {
            return $this->categoryPropertiesInterface;
        } catch (\Throwable $jxN70500) {
            $jcN70500 = \JR::caught($jxN70500);
            if (($jcN70500 instanceof \java\lang\Exception)) {
                $e = $jcN70500;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN70500;
            }
        }
    }
    public function jinit_RootStoreThemeCategoryPropertiesFactory_2($a1, $a2) {
        if (\JR::isA($a1, 'TransformInfoInterface') && \JR::isA($a2, 'AbPath')) {
            return $this->jinit_RootStoreThemeCategoryPropertiesFactory_2_TransformInfoInterface_AbPath($a1, $a2);
        }
        if (\JR::isA($a1, 'TransformInfoInterface') && \JR::isA($a2, 'Node')) {
            return $this->jinit_RootStoreThemeCategoryPropertiesFactory_2_TransformInfoInterface_Node($a1, $a2);
        }
        if (\JR::isA($a1, 'TransformInfoInterface') && \JR::isA($a2, 'HashMap')) {
            return $this->jinit_RootStoreThemeCategoryPropertiesFactory_2_TransformInfoInterface_HashMap($a1, $a2);
        }
        return $this->jinit_RootStoreThemeCategoryPropertiesFactory_2_TransformInfoInterface_AbPath($a1, $a2);
    }
}

\org\allbinary\business\category\properties\root\store\theme\RootStoreThemeCategoryPropertiesFactory::jclinit();

