<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class InGameFeatureChoiceGroups extends \java\lang\Object_ {
    public $hashtable = null;
    public static $jci_InGameFeatureChoiceGroups = false;
    public static $gameFeatureChoiceGroupsExclusive = null;
    public static $gameFeatureChoiceGroupsMultiple = null;

    public static function jclinit() {
        if (self::$jci_InGameFeatureChoiceGroups) {
            return;
        }
        self::$jci_InGameFeatureChoiceGroups = true;
        self::$gameFeatureChoiceGroupsExclusive = (new \org\allbinary\game\configuration\feature\InGameFeatureChoiceGroups())->jinit_InGameFeatureChoiceGroups_0();
        self::$gameFeatureChoiceGroupsMultiple = (new \org\allbinary\game\configuration\feature\InGameFeatureChoiceGroups())->jinit_InGameFeatureChoiceGroups_0();
    }

    public function initFields_InGameFeatureChoiceGroups() {
        $this->hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        return $this;
    }
    public function jinit_InGameFeatureChoiceGroups_0() {
        $this->jinit_Object_0();
        $this->initFields_InGameFeatureChoiceGroups();
        return $this;
    }
    public static function getExclusiveInstance_0() {
        return self::$gameFeatureChoiceGroupsExclusive;
    }
    public static function getMultipleInstance_0() {
        return self::$gameFeatureChoiceGroupsMultiple;
    }
    public function get_0() {
        return $this->hashtable;
    }
    public function add_2($name, $list) {
        $this->hashtable->put_2($name, $list);
    }
}

\org\allbinary\game\configuration\feature\InGameFeatureChoiceGroups::jclinit();

