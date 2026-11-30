<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonFactory extends \java\lang\Object_ {
    public $LIST = null;
    public $list = null;
    public $savedList = null;
    public $saved = false;
    public static $jci_TouchButtonFactory = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_TouchButtonFactory) {
            return;
        }
        self::$jci_TouchButtonFactory = true;
        self::$SINGLETON = (new \org\allbinary\input\motion\button\TouchButtonFactory())->jinit_TouchButtonFactory_0();
    }

    public function initFields_TouchButtonFactory() {
        $this->LIST = \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0();
        $this->list = $this->LIST;
        $this->savedList = $this->LIST;
        $this->saved = false;
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_TouchButtonFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TouchButtonFactory();
        return $this;
    }
    public function defaultList_0() {
        $this->list = $this->LIST;
        $this->toggle_2(false, $this->LIST);
    }
    public function toggle_2($save, $list) {
        if ((!\JR::same($list, \org\allbinary\util\BasicArrayListUtil::getInstance_0()->getImmutableInstance_0()))) {
            $this->savedList = $list;
            if ((!$this->saved)) {
                $this->list = $this->savedList;
            }
        } else {
            if ($save) {
                if ((!$this->saved)) {
                    $this->saved = true;
                    $this->savedList = $this->list;
                    $this->list = $this->LIST;
                } else {
                }
            } else {
                $this->list = $this->savedList;
                $this->saved = false;
            }
        }
    }
    public function setList_1($list) {
        if (($list === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Null List'));
        }
        $this->list = $list;
    }
    public function getList_0() {
        return $this->list;
    }
}

\org\allbinary\input\motion\button\TouchButtonFactory::jclinit();

