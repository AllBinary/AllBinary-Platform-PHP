<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class FileDomDataModel extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $file = null;
    public static $jci_FileDomDataModel = false;

    public static function jclinit() {
        if (self::$jci_FileDomDataModel) {
            return;
        }
        self::$jci_FileDomDataModel = true;
    }

    public function initFields_FileDomDataModel() {
        return $this;
    }
    public function jinit_FileDomDataModel_1($file) {
        $this->jinit_Object_0();
        $this->initFields_FileDomDataModel();
        $this->file = $file;
        return $this;
    }
    public function toXmlNode_1($document) {
        $tableMappingInterface = (new \org\allbinary\data\tree\dom\FileTableMapping())->jinit_FileTableMapping_1($this->file);
        $hashMap = $tableMappingInterface->toHashMap_0();
        return \org\allbinary\data\tree\dom\ModDomHelper::createNodeWithValueNodes_3($document, 'file', $hashMap);
    }
}

\org\allbinary\data\tree\dom\FileDomDataModel::jclinit();

