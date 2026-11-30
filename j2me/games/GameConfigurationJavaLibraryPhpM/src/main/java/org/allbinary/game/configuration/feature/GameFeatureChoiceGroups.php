<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\configuration\feature;

class GameFeatureChoiceGroups extends \java\lang\Object_ {
    public $hashtable = null;
    public static $jci_GameFeatureChoiceGroups = false;
    public static $gameFeatureChoiceGroupsExclusive = null;
    public static $gameFeatureChoiceGroupsMultiple = null;

    public static function jclinit() {
        if (self::$jci_GameFeatureChoiceGroups) {
            return;
        }
        self::$jci_GameFeatureChoiceGroups = true;
        self::$gameFeatureChoiceGroupsExclusive = (new \org\allbinary\game\configuration\feature\GameFeatureChoiceGroups())->jinit_GameFeatureChoiceGroups_0();
        self::$gameFeatureChoiceGroupsMultiple = (new \org\allbinary\game\configuration\feature\GameFeatureChoiceGroups())->jinit_GameFeatureChoiceGroups_0();
    }

    public function initFields_GameFeatureChoiceGroups() {
        $this->hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        return $this;
    }
    public function jinit_GameFeatureChoiceGroups_0() {
        $this->jinit_Object_0();
        $this->initFields_GameFeatureChoiceGroups();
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

\org\allbinary\game\configuration\feature\GameFeatureChoiceGroups::jclinit();

