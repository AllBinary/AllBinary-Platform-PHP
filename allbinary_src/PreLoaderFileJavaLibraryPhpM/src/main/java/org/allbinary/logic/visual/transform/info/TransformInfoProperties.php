<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfoProperties extends \java\lang\Object_ {
    public $name = null;
    public $label = null;
    public $description = null;
    public $objectFileName = null;
    public $objectConfigFileName = null;
    public $templateFileName = null;
    public static $jci_TransformInfoProperties = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoProperties) {
            return;
        }
        self::$jci_TransformInfoProperties = true;
    }

    public function initFields_TransformInfoProperties() {
        return $this;
    }
    public function jinit_TransformInfoProperties_6($name, $label, $description, $objectFileName, $objectConfigFileName, $templateFileName) {
        $this->jinit_Object_0();
        $this->initFields_TransformInfoProperties();
        $this->name = $name;
        $this->label = $label;
        $this->description = $description;
        $this->objectFileName = $objectFileName;
        $this->templateFileName = $templateFileName;
        $this->objectConfigFileName = $objectConfigFileName;
        return $this;
    }
    public function setName_1($value) {
        $this->name = $value;
    }
    public function setDescription_1($value) {
        $this->description = $value;
    }
    public function setViewFile_1($value) {
        $this->objectFileName = $value;
    }
    public function setTemplateFile_1($value) {
        $this->templateFileName = $value;
    }
    public function setObjectConfigFile_1($value) {
        $this->objectConfigFileName = $value;
    }
    public function getName_0() {
        return $this->name;
    }
    public function getLabel_0() {
        return $this->label;
    }
    public function getDescription_0() {
        return $this->description;
    }
    public function getViewFile_0() {
        return $this->objectFileName;
    }
    public function getTemplateFile_0() {
        return $this->templateFileName;
    }
    public function getObjectConfigFile_0() {
        return $this->objectConfigFileName;
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfoProperties::jclinit();

