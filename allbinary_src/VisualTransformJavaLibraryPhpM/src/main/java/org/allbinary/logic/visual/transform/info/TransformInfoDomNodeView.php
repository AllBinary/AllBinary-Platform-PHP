<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfoDomNodeView extends \org\allbinary\logic\visual\transform\info\TransformInfoDomNode implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public static $jci_TransformInfoDomNodeView = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoDomNodeView) {
            return;
        }
        self::$jci_TransformInfoDomNodeView = true;
    }

    public function initFields_TransformInfoDomNodeView() {
        return $this;
    }
    public function jinit_TransformInfoDomNodeView_2_TransformInfoInterface_String($transformInfoInterface, $mapping) {
        $this->jinit_TransformInfoDomNode_2($transformInfoInterface, $mapping);
        $this->initFields_TransformInfoDomNodeView();
        return $this;
    }
    public function jinit_TransformInfoDomNodeView_1_TransformInfoInterface($transformInfoInterface) {
        $this->jinit_TransformInfoDomNode_1($transformInfoInterface);
        $this->initFields_TransformInfoDomNodeView();
        return $this;
    }
    public function jinit_TransformInfoDomNodeView_2_String_String($name, $mappedName) {
        $this->jinit_TransformInfoDomNode_2($name, $mappedName);
        $this->initFields_TransformInfoDomNodeView();
        return $this;
    }
    public function jinit_TransformInfoDomNodeView_1_String($name) {
        $this->jinit_TransformInfoDomNode_2($name, null);
        $this->initFields_TransformInfoDomNodeView();
        return $this;
    }
    public function toXmlNode_1($document) {
        $transformInfoData = \org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0();
        $subViewNode = $document->createElement_1($transformInfoData->NAME);
        $viewNameAttr = $document->createAttribute_1($transformInfoData->NAME);
        $viewNameAttr->setValue_1($this->getTransformInfoInterface_0()->getName_0());
        $componentNodeAttributes = $subViewNode->getAttributes_0();
        $componentNodeAttributes->setNamedItem_1($viewNameAttr);
        if (($this->getMappedName_0() !== null)) {
            $mappedNameAttr = $document->createAttribute_1($transformInfoData->MAPPED);
            $mappedNameAttr->setValue_1($this->getMappedName_0());
            $componentNodeAttributes->setNamedItem_1($mappedNameAttr);
        }
        return $subViewNode;
    }
    public function jinit_TransformInfoDomNodeView_2($a1, $a2) {
        if (\JR::isStr($a1) && \JR::isStr($a2)) {
            return $this->jinit_TransformInfoDomNodeView_2_String_String($a1, $a2);
        }
        if (\JR::isA($a1, 'TransformInfoInterface') && \JR::isStr($a2)) {
            return $this->jinit_TransformInfoDomNodeView_2_TransformInfoInterface_String($a1, $a2);
        }
        return $this->jinit_TransformInfoDomNodeView_2_String_String($a1, $a2);
    }
    public function jinit_TransformInfoDomNodeView_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->jinit_TransformInfoDomNodeView_1_String($a1);
        }
        if (\JR::isA($a1, 'TransformInfoInterface')) {
            return $this->jinit_TransformInfoDomNodeView_1_TransformInfoInterface($a1);
        }
        return $this->jinit_TransformInfoDomNodeView_1_String($a1);
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfoDomNodeView::jclinit();

