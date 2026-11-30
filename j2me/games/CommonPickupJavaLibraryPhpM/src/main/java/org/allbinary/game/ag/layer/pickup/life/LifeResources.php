<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\pickup\life;

class LifeResources extends \java\lang\Object_ {
    public $RESOURCE = null;
    public static $jci_LifeResources = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_LifeResources) {
            return;
        }
        self::$jci_LifeResources = true;
        self::$SINGLETON = (new \org\allbinary\game\ag\layer\pickup\life\LifeResources())->jinit_LifeResources_0();
    }

    public function initFields_LifeResources() {
        $this->RESOURCE = 'life_drop_20_by_20.png';
        return $this;
    }
    public function jinit_LifeResources_0() {
        $this->jinit_Object_0();
        $this->initFields_LifeResources();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
}

\org\allbinary\game\ag\layer\pickup\life\LifeResources::jclinit();

