<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\store\theme;

class StoreThemeCategory extends \org\allbinary\business\category\Category implements \org\allbinary\business\category\store\theme\StoreThemeCategoryInterface {
    public $transformInfoInterface = null;
    public $themeVector = null;
    public static $jci_StoreThemeCategory = false;

    public static function jclinit() {
        if (self::$jci_StoreThemeCategory) {
            return;
        }
        self::$jci_StoreThemeCategory = true;
    }

    public function initFields_StoreThemeCategory() {
        return $this;
    }
    public function jinit_StoreThemeCategory_3($transformInfoInterface, $categoryPropertiesFactoryInterface, $level) {
        $this->jinit_Category_2($categoryPropertiesFactoryInterface, $level);
        $this->initFields_StoreThemeCategory();
        $this->transformInfoInterface = $transformInfoInterface;
        $this->themeVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_StoreThemeCategory_4_TransformInfoInterface_CategoryInterface_CategoryInterface_CategoryPropertiesFactoryInterface($transformInfoInterface, $rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface) {
        $this->jinit_Category_3($rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface);
        $this->initFields_StoreThemeCategory();
        $this->transformInfoInterface = $transformInfoInterface;
        $this->themeVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_StoreThemeCategory_4_TransformInfoInterface_Node_CategoryPropertiesFactoryInterface_int($transformInfoInterface, $node, $categoryPropertiesFactoryInterface, $level) {
        $this->jinit_Category_2($categoryPropertiesFactoryInterface, $level);
        $this->initFields_StoreThemeCategory();
        $this->transformInfoInterface = $transformInfoInterface;
        $this->themeVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->addThemes_1($node);
        return $this;
    }
    public function jinit_StoreThemeCategory_5($transformInfoInterface, $node, $rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface) {
        $this->jinit_Category_3($rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesFactoryInterface);
        $this->initFields_StoreThemeCategory();
        $this->transformInfoInterface = $transformInfoInterface;
        $this->themeVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->addThemes_1($node);
        return $this;
    }
    public function getTransformInfoInterface_0() {
        return $this->transformInfoInterface;
    }
    public function addThemes_1($node) {
        $themesNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\logic\visual\theme\ThemesData::getInstance_0()->NAME, $node->getChildNodes_0());
        $nodeList = $themesNode->getChildNodes_0();
        $index = 0;
        for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
            $themeNode = $nodeList->item_1($index);
            if ((\JV::compareTo_1($themeNode->getNodeName_0(), \org\allbinary\logic\visual\theme\ThemeData::getInstance_0()->NAME) == 0)) {
                $this->themeVector->add_1((new \org\allbinary\logic\visual\theme\ThemeValidation())->jinit_ThemeValidation_2($this, $themeNode));
            }
        }
    }
    public function addTheme_1($themeValidation) {
        $this->themeVector->add_1($themeValidation);
    }
    public function getThemes_0() {
        return $this->themeVector;
    }
    public function isValid_0() {
        if ((!\JV::booleanValue_0(parent::isValid_0()))) {
            return false;
        }
        return true;
    }
    public function toHashMap_0() {
        $categoryHashMap = parent::toHashMap_0();
        $categoryHashMap->put_2(\org\allbinary\logic\visual\theme\ThemesData::getInstance_0()->NAME, $this->themeVector);
        return $categoryHashMap;
    }
    public function toVector_0() {
        $categoryVector = parent::toVector_0();
        return $categoryVector;
    }
    public function jinit_StoreThemeCategory_4($a1, $a2, $a3, $a4) {
        if (\JR::isA($a1, 'TransformInfoInterface') && \JR::isA($a2, 'Node') && \JR::isA($a3, 'CategoryPropertiesFactoryInterface') && \JR::isInt($a4)) {
            return $this->jinit_StoreThemeCategory_4_TransformInfoInterface_Node_CategoryPropertiesFactoryInterface_int($a1, $a2, $a3, $a4);
        }
        if (\JR::isA($a1, 'TransformInfoInterface') && \JR::isA($a2, 'CategoryInterface') && \JR::isA($a3, 'CategoryInterface') && \JR::isA($a4, 'CategoryPropertiesFactoryInterface')) {
            return $this->jinit_StoreThemeCategory_4_TransformInfoInterface_CategoryInterface_CategoryInterface_CategoryPropertiesFactoryInterface($a1, $a2, $a3, $a4);
        }
        return $this->jinit_StoreThemeCategory_4_TransformInfoInterface_Node_CategoryPropertiesFactoryInterface_int($a1, $a2, $a3, $a4);
    }
}

\org\allbinary\business\category\store\theme\StoreThemeCategory::jclinit();

