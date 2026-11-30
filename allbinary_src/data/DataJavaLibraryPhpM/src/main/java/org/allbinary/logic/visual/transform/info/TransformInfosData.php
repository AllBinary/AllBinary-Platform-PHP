<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfosData extends \java\lang\Object_ {
    public $NAME = null;
    public $GROUP = null;
    public $ALL = null;
    public $PREVIEW = null;
    public $SMALL_PREVIEW = null;
    public static $jci_TransformInfosData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformInfosData) {
            return;
        }
        self::$jci_TransformInfosData = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\info\TransformInfosData())->jinit_TransformInfosData_0();
    }

    public function initFields_TransformInfosData() {
        $this->NAME = 'TRANSFORM_INFOS_NAME';
        $this->GROUP = 'TRANSFORM_INFOS_GROUP';
        $this->ALL = 'TRANSFORM_INFOS_ALL';
        $this->PREVIEW = 'TRANSFORM_INFOS_PREVIEW';
        $this->SMALL_PREVIEW = 'TRANSFORM_INFOS_SMALL_PREVIEW';
        return $this;
    }
    public function jinit_TransformInfosData_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfosData();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfosData::jclinit();

