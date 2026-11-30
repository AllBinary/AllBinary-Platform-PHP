<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\hierarchy;

class CategoryHierarchy extends \java\lang\Object_ implements \org\allbinary\business\category\hierarchy\CategoryHierarchyInterface {
    public $rootCategoryInterface = null;
    public $parentCategoryInterface = null;
    public $level = 0;
    public static $jci_CategoryHierarchy = false;

    public static function jclinit() {
        if (self::$jci_CategoryHierarchy) {
            return;
        }
        self::$jci_CategoryHierarchy = true;
    }

    public function initFields_CategoryHierarchy() {
        return $this;
    }
    public function jinit_CategoryHierarchy_2($rootCategoryInterface, $parentCategoryInterface) {
        $this->jinit_Object_0();
        $this->initFields_CategoryHierarchy();
        $this->level = 0;
        $this->setRoot_1($rootCategoryInterface);
        $this->setParent_1($parentCategoryInterface);
        return $this;
    }
    public function jinit_CategoryHierarchy_3_CategoryInterface_CategoryInterface_int($rootCategoryInterface, $parentCategoryInterface, $level) {
        $this->jinit_Object_0();
        $this->initFields_CategoryHierarchy();
        $this->level = $level;
        $this->setRoot_1($rootCategoryInterface);
        $this->setParent_1($parentCategoryInterface);
        return $this;
    }
    public function jinit_CategoryHierarchy_3_CategoryInterface_CategoryInterface_HashMap($rootCategoryInterface, $parentCategoryInterface, $categoryPropertiesHashMap) {
        $this->jinit_Object_0();
        $this->initFields_CategoryHierarchy();
        $levelString = \org\allbinary\logic\string\StringUtil::getInstance_0()->getNonNull_1($categoryPropertiesHashMap->get_1(\org\allbinary\business\category\CategoryData::getInstance_0()->LEVEL));
        $this->level = \JV::intValue_0(\java\lang\Integer::valueOf_1($levelString));
        $this->setRoot_1($rootCategoryInterface);
        $this->setParent_1($parentCategoryInterface);
        return $this;
    }
    public function getLevel_0() {
        return $this->level;
    }
    public function getLevelString_0() {
        return \java\lang\Integer::toString_1($this->level);
    }
    public function setLevel_1($level) {
        $this->level = $level;
    }
    public function setParent_1($categoryInterface) {
        $this->parentCategoryInterface = $categoryInterface;
    }
    public function setRoot_1($categoryInterface) {
        $this->rootCategoryInterface = $categoryInterface;
    }
    public function getRoot_0() {
        return $this->rootCategoryInterface;
    }
    public function getParent_0() {
        return $this->parentCategoryInterface;
    }
    public function jinit_CategoryHierarchy_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'CategoryInterface') && \JR::isA($a2, 'CategoryInterface') && \JR::isInt($a3)) {
            return $this->jinit_CategoryHierarchy_3_CategoryInterface_CategoryInterface_int($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'CategoryInterface') && \JR::isA($a2, 'CategoryInterface') && \JR::isA($a3, 'HashMap')) {
            return $this->jinit_CategoryHierarchy_3_CategoryInterface_CategoryInterface_HashMap($a1, $a2, $a3);
        }
        return $this->jinit_CategoryHierarchy_3_CategoryInterface_CategoryInterface_int($a1, $a2, $a3);
    }
}

\org\allbinary\business\category\hierarchy\CategoryHierarchy::jclinit();

