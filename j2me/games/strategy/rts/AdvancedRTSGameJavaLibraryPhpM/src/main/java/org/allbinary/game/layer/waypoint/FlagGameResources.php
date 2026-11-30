<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\waypoint;

class FlagGameResources extends \org\allbinary\game\layer\resources\BasicGameResources {
    public $NAME = null;
    public $RESOURCE_ICON_ANIMATION = null;
    public $RESOURCE_ICON_BUILD = null;
    public $RESOURCE_ICON = null;
    public $ICON_SIZE = null;
    public static $jci_FlagGameResources = false;
    public static $ICON = '_icon';
    public static $BUILD = '_build';
    public static $DESTROY = '_destroy';
    public static $ICON_BUILD = null;

    public static function jclinit() {
        if (self::$jci_FlagGameResources) {
            return;
        }
        self::$jci_FlagGameResources = true;
        self::$ICON_BUILD = ('_icon' . \JR::s(self::$BUILD));
    }

    public function initFields_FlagGameResources() {
        $this->NAME = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->RESOURCE_ICON_ANIMATION = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->RESOURCE_ICON_BUILD = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->RESOURCE_ICON = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->ICON_SIZE = '_64_by_64.png';
        return $this;
    }
    public function jinit_FlagGameResources_0() {
        $this->jinit_BasicGameResources_0();
        $this->initFields_FlagGameResources();
        return $this;
    }
    public function append_2($ROOT, $sizeString) {
        parent::append_2($ROOT, $sizeString);
        $string = \org\allbinary\game\layer\resources\GameGraphicsResourceUtil::getInstance_0()->getName_0();
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->delete_2(0, \JV::length_0(\org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer));
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1($ROOT);
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1(self::$DESTROY);
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1($string);
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1($sizeString);
        $this->RESOURCE_DESTROY = \JV::toString_0(\org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer);
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->delete_2(0, \JV::length_0(\org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer));
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1(self::$ICON);
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1($ROOT);
        $this->RESOURCE_ICON_ANIMATION = \JV::toString_0(\org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer);
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->delete_2(0, \JV::length_0(\org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer));
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1($ROOT);
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1(self::$ICON);
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1($string);
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1($this->ICON_SIZE);
        $this->RESOURCE_ICON = \JV::toString_0(\org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer);
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->delete_2(0, \JV::length_0(\org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer));
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1($ROOT);
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1(self::$ICON_BUILD);
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1($string);
        \org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer->append_1($this->ICON_SIZE);
        $this->RESOURCE_ICON_BUILD = \JV::toString_0(\org\allbinary\game\layer\resources\BasicGameResources::$stringBuffer);
    }
}

\org\allbinary\game\layer\waypoint\FlagGameResources::jclinit();

