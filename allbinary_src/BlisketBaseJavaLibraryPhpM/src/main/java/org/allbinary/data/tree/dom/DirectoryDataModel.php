<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class DirectoryDataModel extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface, \org\allbinary\logic\visual\transform\TransformInterface {
    public $fileBasicArrayList = null;
    public $transformDocumentInterface = null;
    public $NO_TYPE = 0;
    public static $jci_DirectoryDataModel = false;

    public static function jclinit() {
        if (self::$jci_DirectoryDataModel) {
            return;
        }
        self::$jci_DirectoryDataModel = true;
    }

    public function initFields_DirectoryDataModel() {
        $this->NO_TYPE = 0;
        return $this;
    }
    public function jinit_DirectoryDataModel_1($file) {
        $this->jinit_Object_0();
        $this->initFields_DirectoryDataModel();
        $this->fileBasicArrayList = \org\allbinary\logic\io\file\directory\Directory::getInstance_0()->search_1($file);
        $this->transformDocumentInterface = \org\allbinary\logic\visual\transform\data\TransformDocumentFactory::getInstance_0();
        return $this;
    }
    public function getTypeId_0() {
        return $this->NO_TYPE;
    }
    public function getTransformInfoInterface_0() {
        return null;
    }
    public function setTransformDocumentInterface_1($transformDocumentInterface) {
        $this->transformDocumentInterface = $transformDocumentInterface;
    }
    public function getTransformDocumentInterface_0() {
        return $this->transformDocumentInterface;
    }
    public function toXmlNode_1($document) {
        $dirNode = $document->createElement_1('dir');
        $size = $this->fileBasicArrayList->size_0();
        $nextFile = null;
        $fileNode = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextFile = $this->fileBasicArrayList->get_1($index);
            $fileNode = (new \org\allbinary\data\tree\dom\FileDomDataModel())->jinit_FileDomDataModel_1($nextFile)->toXmlNode_1($document);
            $dirNode->appendChild_1($fileNode);
        }
        return $dirNode;
    }
    public function toXmlDoc_0() {
        return $this->getTransformDocumentInterface_0()->getDoc_0();
    }
    public function view_0() {
        $node = $this->toXmlNode_1($this->getTransformDocumentInterface_0()->getDoc_0());
        $this->getTransformDocumentInterface_0()->getBaseNode_0()->appendChild_1($node);
        return \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($this->getTransformDocumentInterface_0()->getDoc_0());
    }
}

\org\allbinary\data\tree\dom\DirectoryDataModel::jclinit();

