<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class CustomTransformInfo extends \org\allbinary\logic\visual\transform\info\TransformInfo implements \org\allbinary\logic\visual\transform\info\TransformInfoInterface {
    public static $jci_CustomTransformInfo = false;

    public static function jclinit() {
        if (self::$jci_CustomTransformInfo) {
            return;
        }
        self::$jci_CustomTransformInfo = true;
    }

    public function initFields_CustomTransformInfo() {
        return $this;
    }
    public function jinit_CustomTransformInfo_8($outputTypeName, $inputOutputTypeName, $inputOutputTypeFile, $name, $objectFileName, $objectConfigFileName, $templateFileName, $dataFileName) {
        $this->jinit_TransformInfo_0();
        $this->initFields_CustomTransformInfo();
        return $this;
    }
}

\org\allbinary\logic\visual\transform\info\CustomTransformInfo::jclinit();

