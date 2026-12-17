<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\store;

class StoreCategoryFactory extends \org\allbinary\business\category\CategoryAbstractFactory implements \org\allbinary\business\category\CategoryFactoryInterface {
    public $logUtil = null;
    public $transformInfoInterface = null;
    public static $jci_StoreCategoryFactory = false;

    public static function jclinit() {
        if (self::$jci_StoreCategoryFactory) {
            return;
        }
        self::$jci_StoreCategoryFactory = true;
    }

    public function initFields_StoreCategoryFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StoreCategoryFactory_1($transformInfoInterface) {
        $this->jinit_CategoryAbstractFactory_0();
        $this->initFields_StoreCategoryFactory();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'StoreCategoryFactory(TransformInfoInterface transformInfoInterface)');
        }
        $this->transformInfoInterface = $transformInfoInterface;
        return $this;
    }
    public function getRootInstance_0() {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\root\store\RootStoreCategoryPropertiesFactory())->jinit_RootStoreCategoryPropertiesFactory_1($this->transformInfoInterface);
            return (new \org\allbinary\business\category\Category())->jinit_Category_1($categoryPropertiesFactoryInterface);
        } catch (\Throwable $jxN72132) {
            $jcN72132 = \JR::caught($jxN72132);
            if (($jcN72132 instanceof \java\lang\Exception)) {
                $e = $jcN72132;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(String, int)', $e);
            }
            return null;
            } else {
                throw $jxN72132;
            }
        }
    }
    public function getRootInstance_1($categoryPath) {
        try {
            $level = \org\allbinary\business\category\CategoryUtil::getPathLevel_1($categoryPath);
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\root\store\RootStoreCategoryPropertiesFactory())->jinit_RootStoreCategoryPropertiesFactory_2($this->transformInfoInterface, $categoryPath);
            return (new \org\allbinary\business\category\Category())->jinit_Category_2($categoryPropertiesFactoryInterface, $level);
        } catch (\Throwable $jxN72442) {
            $jcN72442 = \JR::caught($jxN72442);
            if (($jcN72442 instanceof \java\lang\Exception)) {
                $e = $jcN72442;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(String, int)', $e);
            }
            return null;
            } else {
                throw $jxN72442;
            }
        }
    }
    public function getRootInstanceFromNode_1($node) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\root\store\RootStoreCategoryPropertiesFactory())->jinit_RootStoreCategoryPropertiesFactory_2($this->transformInfoInterface, $node);
            $categoryPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2(\org\allbinary\business\category\CategoryUtil::getNameFromNode_1($node), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $level = \org\allbinary\business\category\CategoryUtil::getPathLevel_1($categoryPath);
            return (new \org\allbinary\business\category\Category())->jinit_Category_2($categoryPropertiesFactoryInterface, $level);
        } catch (\Throwable $jxN72835) {
            $jcN72835 = \JR::caught($jxN72835);
            if (($jcN72835 instanceof \java\lang\Exception)) {
                $e = $jcN72835;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(String, int)', $e);
            }
            return null;
            } else {
                throw $jxN72835;
            }
        }
    }
}

\org\allbinary\business\category\store\StoreCategoryFactory::jclinit();

