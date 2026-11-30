<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\properties\root\store;

class RootStoreCategoryPropertiesFactory extends \java\lang\Object_ implements \org\allbinary\business\category\properties\CategoryPropertiesFactoryInterface {
    public $logUtil = null;
    public $categoryPropertiesInterface = null;
    public static $jci_RootStoreCategoryPropertiesFactory = false;

    public static function jclinit() {
        if (self::$jci_RootStoreCategoryPropertiesFactory) {
            return;
        }
        self::$jci_RootStoreCategoryPropertiesFactory = true;
    }

    public function initFields_RootStoreCategoryPropertiesFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_RootStoreCategoryPropertiesFactory_1($transformInfoInterface) {
        $this->jinit_Object_0();
        $this->initFields_RootStoreCategoryPropertiesFactory();
        $this->categoryPropertiesInterface = (new \org\allbinary\business\category\properties\root\store\RootStoreCategoryProperties())->jinit_RootStoreCategoryProperties_1($transformInfoInterface);
        return $this;
    }
    public function jinit_RootStoreCategoryPropertiesFactory_2_TransformInfoInterface_AbPath($transformInfoInterface, $abPath) {
        $this->jinit_Object_0();
        $this->initFields_RootStoreCategoryPropertiesFactory();
        $this->categoryPropertiesInterface = (new \org\allbinary\business\category\properties\root\store\RootStoreCategoryProperties())->jinit_RootStoreCategoryProperties_2($transformInfoInterface, $abPath);
        return $this;
    }
    public function jinit_RootStoreCategoryPropertiesFactory_2_TransformInfoInterface_Node($transformInfoInterface, $node) {
        $this->jinit_Object_0();
        $this->initFields_RootStoreCategoryPropertiesFactory();
        $this->categoryPropertiesInterface = (new \org\allbinary\business\category\properties\root\store\RootStoreCategoryProperties())->jinit_RootStoreCategoryProperties_2($transformInfoInterface, $node);
        return $this;
    }
    public function jinit_RootStoreCategoryPropertiesFactory_2_TransformInfoInterface_HashMap($transformInfoInterface, $categoryPropertiesHashMap) {
        $this->jinit_Object_0();
        $this->initFields_RootStoreCategoryPropertiesFactory();
        $this->categoryPropertiesInterface = (new \org\allbinary\business\category\properties\root\store\RootStoreCategoryProperties())->jinit_RootStoreCategoryProperties_2($transformInfoInterface, $categoryPropertiesHashMap);
        return $this;
    }
    public function getInstance_0() {
        try {
            return $this->categoryPropertiesInterface;
        } catch (\Throwable $jxN70469) {
            $jcN70469 = \JR::caught($jxN70469);
            if (($jcN70469 instanceof \java\lang\Exception)) {
                $e = $jcN70469;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN70469;
            }
        }
    }
    public function jinit_RootStoreCategoryPropertiesFactory_2($a1, $a2) {
        if (\JR::isA($a1, 'TransformInfoInterface') && \JR::isA($a2, 'AbPath')) {
            return $this->jinit_RootStoreCategoryPropertiesFactory_2_TransformInfoInterface_AbPath($a1, $a2);
        }
        if (\JR::isA($a1, 'TransformInfoInterface') && \JR::isA($a2, 'Node')) {
            return $this->jinit_RootStoreCategoryPropertiesFactory_2_TransformInfoInterface_Node($a1, $a2);
        }
        if (\JR::isA($a1, 'TransformInfoInterface') && \JR::isA($a2, 'HashMap')) {
            return $this->jinit_RootStoreCategoryPropertiesFactory_2_TransformInfoInterface_HashMap($a1, $a2);
        }
        return $this->jinit_RootStoreCategoryPropertiesFactory_2_TransformInfoInterface_AbPath($a1, $a2);
    }
}

\org\allbinary\business\category\properties\root\store\RootStoreCategoryPropertiesFactory::jclinit();

