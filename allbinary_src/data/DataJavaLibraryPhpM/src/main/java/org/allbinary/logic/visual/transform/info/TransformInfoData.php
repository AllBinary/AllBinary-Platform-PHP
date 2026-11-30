<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfoData extends \java\lang\Object_ {
    public $PARENT = null;
    public $MAPPED = null;
    public $NAME = null;
    public $DESCRIPTION = null;
    public $CATEGORY = null;
    public $OBJECTFILENAME = null;
    public $OBJECT = null;
    public $OBJECTCONFIGFILENAME = null;
    public $OBJECTCONFIG = null;
    public $TEMPLATEFILENAME = null;
    public $TEMPLATE = null;
    public $DATAFILENAME = null;
    public $DATA = null;
    public $LABEL = null;
    public $OWNER = null;
    public $PARTIAL = null;
    public static $jci_TransformInfoData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformInfoData) {
            return;
        }
        self::$jci_TransformInfoData = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\info\TransformInfoData())->jinit_TransformInfoData_0();
    }

    public function initFields_TransformInfoData() {
        $this->PARENT = 'TRANSFORM_INFO_PARENT';
        $this->MAPPED = 'TRANSFORM_INFO_MAPPED';
        $this->NAME = 'TRANSFORM_INFO_NAME';
        $this->DESCRIPTION = 'TRANSFORM_INFO_DESCRIPTION';
        $this->CATEGORY = 'TRANSFORM_INFO_CATEGORY';
        $this->OBJECTFILENAME = 'TRANSFORM_INFO_OBJECTFILENAME';
        $this->OBJECT = 'TRANSFORM_INFO_OBJECT';
        $this->OBJECTCONFIGFILENAME = 'TRANSFORM_INFO_OBJECTCONFIGFILENAME';
        $this->OBJECTCONFIG = 'TRANSFORM_INFO_OBJECTCONFIG';
        $this->TEMPLATEFILENAME = 'TRANSFORM_INFO_TEMPLATEFILENAME';
        $this->TEMPLATE = 'TRANSFORM_INFO_TEMPLATE';
        $this->DATAFILENAME = 'TRANSFORM_INFO_DATAFILENAME';
        $this->DATA = 'TRANSFORM_INFO_DATA';
        $this->LABEL = 'TRANSFORM_INFO_LABEL';
        $this->OWNER = ('OWNER_' . \JR::s($this->NAME));
        $this->PARTIAL = ('PARTIAL_' . \JR::s($this->NAME));
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformInfoData_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoData();
        return $this;
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfoData::jclinit();

