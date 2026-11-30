<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\store\theme;

class StoreThemeCategoryFactory extends \java\lang\Object_ implements \org\allbinary\business\category\CategoryFactoryInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $transformInfoInterface = null;
    public static $jci_StoreThemeCategoryFactory = false;

    public static function jclinit() {
        if (self::$jci_StoreThemeCategoryFactory) {
            return;
        }
        self::$jci_StoreThemeCategoryFactory = true;
    }

    public function initFields_StoreThemeCategoryFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_StoreThemeCategoryFactory_1($transformInfoInterface) {
        $this->jinit_Object_0();
        $this->initFields_StoreThemeCategoryFactory();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'StoreCategoryFactory(TransformInfoInterface transformInfoInterface)');
        }
        $this->transformInfoInterface = $transformInfoInterface;
        return $this;
    }
    public function getRootInstance_0() {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\root\store\theme\RootStoreThemeCategoryPropertiesFactory())->jinit_RootStoreThemeCategoryPropertiesFactory_1($this->transformInfoInterface);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_3($this->transformInfoInterface, $categoryPropertiesFactoryInterface, 0);
        } catch (\Throwable $jxN71166) {
            $jcN71166 = \JR::caught($jxN71166);
            if (($jcN71166 instanceof \java\lang\Exception)) {
                $e = $jcN71166;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getRootInstance()', $e);
            }
            return null;
            } else {
                throw $jxN71166;
            }
        }
    }
    public function getRootInstance_1($categoryAbPath) {
        try {
            $level = \org\allbinary\business\category\CategoryUtil::getPathLevel_1($categoryAbPath);
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\root\store\theme\RootStoreThemeCategoryPropertiesFactory())->jinit_RootStoreThemeCategoryPropertiesFactory_2($this->transformInfoInterface, $categoryAbPath);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_3($this->transformInfoInterface, $categoryPropertiesFactoryInterface, $level);
        } catch (\Throwable $jxN71491) {
            $jcN71491 = \JR::caught($jxN71491);
            if (($jcN71491 instanceof \java\lang\Exception)) {
                $e = $jcN71491;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getRootInstance(String)', $e);
            }
            return null;
            } else {
                throw $jxN71491;
            }
        }
    }
    public function getRootInstanceFromNode_1($node) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\root\store\theme\RootStoreThemeCategoryPropertiesFactory())->jinit_RootStoreThemeCategoryPropertiesFactory_2($this->transformInfoInterface, $node);
            $categoryPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2(\org\allbinary\business\category\CategoryUtil::getNameFromNode_1($node), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $level = \org\allbinary\business\category\CategoryUtil::getPathLevel_1($categoryPath);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_4($this->transformInfoInterface, $node, $categoryPropertiesFactoryInterface, $level);
        } catch (\Throwable $jxN71898) {
            $jcN71898 = \JR::caught($jxN71898);
            if (($jcN71898 instanceof \java\lang\Exception)) {
                $e = $jcN71898;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getRootInstance(node)', $e);
            }
            return null;
            } else {
                throw $jxN71898;
            }
        }
    }
    public function getInstance_2_String_int($categoryPath, $level) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($categoryPath);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_3($this->transformInfoInterface, $categoryPropertiesFactoryInterface, $level);
        } catch (\Throwable $jxN72402) {
            $jcN72402 = \JR::caught($jxN72402);
            if (($jcN72402 instanceof \java\lang\Exception)) {
                $e = $jcN72402;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(String, int)', $e);
            }
            return null;
            } else {
                throw $jxN72402;
            }
        }
    }
    public function getInstance_3_CategoryInterface_CategoryInterface_String($rootCategoryInterface, $parentCategoryInterface, $categoryPath) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($categoryPath);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_4($this->transformInfoInterface, $rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface);
        } catch (\Throwable $jxN72761) {
            $jcN72761 = \JR::caught($jxN72761);
            if (($jcN72761 instanceof \java\lang\Exception)) {
                $e = $jcN72761;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(CategoryInterface, CategoryInterface , String, int)', $e);
            }
            return null;
            } else {
                throw $jxN72761;
            }
        }
    }
    public function getInstance_2_Node_int($node, $level) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($node);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_3($this->transformInfoInterface, $categoryPropertiesFactoryInterface, $level);
        } catch (\Throwable $jxN73146) {
            $jcN73146 = \JR::caught($jxN73146);
            if (($jcN73146 instanceof \java\lang\Exception)) {
                $e = $jcN73146;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(Node, int)', $e);
            }
            return null;
            } else {
                throw $jxN73146;
            }
        }
    }
    public function getInstance_3_CategoryInterface_CategoryInterface_Node($rootCategoryInterface, $parentCategoryInterface, $node) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($node);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_4($this->transformInfoInterface, $rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface);
        } catch (\Throwable $jxN73501) {
            $jcN73501 = \JR::caught($jxN73501);
            if (($jcN73501 instanceof \java\lang\Exception)) {
                $e = $jcN73501;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(CategoryInterface, CategoryInterface, Node, int)', $e);
            }
            return null;
            } else {
                throw $jxN73501;
            }
        }
    }
    public function getInstance_2_HashMap_int($categoryPropertiesHashMap, $level) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($categoryPropertiesHashMap);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_3($this->transformInfoInterface, $categoryPropertiesFactoryInterface, $level);
        } catch (\Throwable $jxN73882) {
            $jcN73882 = \JR::caught($jxN73882);
            if (($jcN73882 instanceof \java\lang\Exception)) {
                $e = $jcN73882;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(HashMap)', $e);
            }
            return null;
            } else {
                throw $jxN73882;
            }
        }
    }
    public function getInstance_3_CategoryInterface_CategoryInterface_HashMap($rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesHashMap) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($categoryPropertiesHashMap);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_4($this->transformInfoInterface, $rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface);
        } catch (\Throwable $jxN74241) {
            $jcN74241 = \JR::caught($jxN74241);
            if (($jcN74241 instanceof \java\lang\Exception)) {
                $e = $jcN74241;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(CategoryInterface, CategoryInterface, HashMap)', $e);
            }
            return null;
            } else {
                throw $jxN74241;
            }
        }
    }
    public function getInstance_2($a1, $a2) {
        if (\JR::isStr($a1) && \JR::isInt($a2)) {
            return $this->getInstance_2_String_int($a1, $a2);
        }
        if (\JR::isA($a1, 'Node') && \JR::isInt($a2)) {
            return $this->getInstance_2_Node_int($a1, $a2);
        }
        if (\JR::isA($a1, 'HashMap') && \JR::isInt($a2)) {
            return $this->getInstance_2_HashMap_int($a1, $a2);
        }
        return $this->getInstance_2_String_int($a1, $a2);
    }
    public function getInstance_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'CategoryInterface') && \JR::isA($a2, 'CategoryInterface') && \JR::isStr($a3)) {
            return $this->getInstance_3_CategoryInterface_CategoryInterface_String($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'CategoryInterface') && \JR::isA($a2, 'CategoryInterface') && \JR::isA($a3, 'Node')) {
            return $this->getInstance_3_CategoryInterface_CategoryInterface_Node($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'CategoryInterface') && \JR::isA($a2, 'CategoryInterface') && \JR::isA($a3, 'HashMap')) {
            return $this->getInstance_3_CategoryInterface_CategoryInterface_HashMap($a1, $a2, $a3);
        }
        return $this->getInstance_3_CategoryInterface_CategoryInterface_String($a1, $a2, $a3);
    }
}

\org\allbinary\business\category\store\theme\StoreThemeCategoryFactory::jclinit();

