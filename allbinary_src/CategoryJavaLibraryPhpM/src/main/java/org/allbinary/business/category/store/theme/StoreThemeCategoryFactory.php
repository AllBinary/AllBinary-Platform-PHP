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
        } catch (\Throwable $jxN72348) {
            $jcN72348 = \JR::caught($jxN72348);
            if (($jcN72348 instanceof \java\lang\Exception)) {
                $e = $jcN72348;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getRootInstance()', $e);
            }
            return null;
            } else {
                throw $jxN72348;
            }
        }
    }
    public function getRootInstance_1($categoryAbPath) {
        try {
            $level = \org\allbinary\business\category\CategoryUtil::getPathLevel_1($categoryAbPath);
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\root\store\theme\RootStoreThemeCategoryPropertiesFactory())->jinit_RootStoreThemeCategoryPropertiesFactory_2($this->transformInfoInterface, $categoryAbPath);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_3($this->transformInfoInterface, $categoryPropertiesFactoryInterface, $level);
        } catch (\Throwable $jxN72673) {
            $jcN72673 = \JR::caught($jxN72673);
            if (($jcN72673 instanceof \java\lang\Exception)) {
                $e = $jcN72673;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getRootInstance(String)', $e);
            }
            return null;
            } else {
                throw $jxN72673;
            }
        }
    }
    public function getRootInstanceFromNode_1($node) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\root\store\theme\RootStoreThemeCategoryPropertiesFactory())->jinit_RootStoreThemeCategoryPropertiesFactory_2($this->transformInfoInterface, $node);
            $categoryPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2(\org\allbinary\business\category\CategoryUtil::getNameFromNode_1($node), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $level = \org\allbinary\business\category\CategoryUtil::getPathLevel_1($categoryPath);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_4($this->transformInfoInterface, $node, $categoryPropertiesFactoryInterface, $level);
        } catch (\Throwable $jxN73080) {
            $jcN73080 = \JR::caught($jxN73080);
            if (($jcN73080 instanceof \java\lang\Exception)) {
                $e = $jcN73080;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getRootInstance(node)', $e);
            }
            return null;
            } else {
                throw $jxN73080;
            }
        }
    }
    public function getInstance_2_String_int($categoryPath, $level) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($categoryPath);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_3($this->transformInfoInterface, $categoryPropertiesFactoryInterface, $level);
        } catch (\Throwable $jxN73584) {
            $jcN73584 = \JR::caught($jxN73584);
            if (($jcN73584 instanceof \java\lang\Exception)) {
                $e = $jcN73584;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(String, int)', $e);
            }
            return null;
            } else {
                throw $jxN73584;
            }
        }
    }
    public function getInstance_3_CategoryInterface_CategoryInterface_String($rootCategoryInterface, $parentCategoryInterface, $categoryPath) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($categoryPath);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_4($this->transformInfoInterface, $rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface);
        } catch (\Throwable $jxN73943) {
            $jcN73943 = \JR::caught($jxN73943);
            if (($jcN73943 instanceof \java\lang\Exception)) {
                $e = $jcN73943;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(CategoryInterface, CategoryInterface , String, int)', $e);
            }
            return null;
            } else {
                throw $jxN73943;
            }
        }
    }
    public function getInstance_2_Node_int($node, $level) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($node);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_3($this->transformInfoInterface, $categoryPropertiesFactoryInterface, $level);
        } catch (\Throwable $jxN74328) {
            $jcN74328 = \JR::caught($jxN74328);
            if (($jcN74328 instanceof \java\lang\Exception)) {
                $e = $jcN74328;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(Node, int)', $e);
            }
            return null;
            } else {
                throw $jxN74328;
            }
        }
    }
    public function getInstance_3_CategoryInterface_CategoryInterface_Node($rootCategoryInterface, $parentCategoryInterface, $node) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($node);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_4($this->transformInfoInterface, $rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface);
        } catch (\Throwable $jxN74683) {
            $jcN74683 = \JR::caught($jxN74683);
            if (($jcN74683 instanceof \java\lang\Exception)) {
                $e = $jcN74683;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(CategoryInterface, CategoryInterface, Node, int)', $e);
            }
            return null;
            } else {
                throw $jxN74683;
            }
        }
    }
    public function getInstance_2_HashMap_int($categoryPropertiesHashMap, $level) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($categoryPropertiesHashMap);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_3($this->transformInfoInterface, $categoryPropertiesFactoryInterface, $level);
        } catch (\Throwable $jxN75064) {
            $jcN75064 = \JR::caught($jxN75064);
            if (($jcN75064 instanceof \java\lang\Exception)) {
                $e = $jcN75064;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(HashMap)', $e);
            }
            return null;
            } else {
                throw $jxN75064;
            }
        }
    }
    public function getInstance_3_CategoryInterface_CategoryInterface_HashMap($rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesHashMap) {
        try {
            $categoryPropertiesFactoryInterface = (new \org\allbinary\business\category\properties\CategoryPropertiesFactory())->jinit_CategoryPropertiesFactory_1($categoryPropertiesHashMap);
            return (new \org\allbinary\business\category\store\theme\StoreThemeCategory())->jinit_StoreThemeCategory_4($this->transformInfoInterface, $rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface);
        } catch (\Throwable $jxN75423) {
            $jcN75423 = \JR::caught($jxN75423);
            if (($jcN75423 instanceof \java\lang\Exception)) {
                $e = $jcN75423;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->ENTITYFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(CategoryInterface, CategoryInterface, HashMap)', $e);
            }
            return null;
            } else {
                throw $jxN75423;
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

