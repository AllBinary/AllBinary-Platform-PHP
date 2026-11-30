<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic\configuration\profile\actions\script;

class GenericProfileActionScript extends \javax\swing\tree\DefaultMutableTreeNode implements \org\allbinary\input\automation\actions\script\ProfileActionScriptNodeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $genericProfileActionJPanel = null;
    public $profileActionConditionInterfaceVector = null;
    public static $jci_GenericProfileActionScript = false;
    public static $NAME = 'Root';

    public static function jclinit() {
        if (self::$jci_GenericProfileActionScript) {
            return;
        }
        self::$jci_GenericProfileActionScript = true;
    }

    public function initFields_GenericProfileActionScript() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_GenericProfileActionScript_2($genericProfileActionJPanel, $node) {
        $this->jinit_DefaultMutableTreeNode_1(self::$NAME);
        $this->initFields_GenericProfileActionScript();
        $this->genericProfileActionJPanel = $genericProfileActionJPanel;
        $this->setProfileActionConditionInterfaceVector_1((new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
        $actionScriptNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionData::$SCRIPT, $node->getChildNodes_0());
        if (($actionScriptNode !== null)) {
            $nodeList = $actionScriptNode->getChildNodes_0();
            $index = 0;
            for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
                $actionConditionNode = $nodeList->item_1($index);
                if ((\JR::same($actionConditionNode->getNodeType_0(), \org\w3c\dom\Node::$ELEMENT_NODE))) {
                    $this->addCondition_1(\org\allbinary\input\automation\actions\script\condition\ProfileActionScriptConditionFactory::getInstance_1($actionConditionNode));
                }
            }
        } else {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Profile Action Script Node Null'));
        }
        return $this;
    }
    public function jinit_GenericProfileActionScript_1($genericProfileActionJPanel) {
        $this->jinit_DefaultMutableTreeNode_0();
        $this->initFields_GenericProfileActionScript();
        $this->genericProfileActionJPanel = $genericProfileActionJPanel;
        $this->setProfileActionConditionInterfaceVector_1((new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
        return $this;
    }
    public function addCondition_1($profileActionScriptNodeInterface) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'addCondition');
        $this->getProfileActionConditionInterfaceVector_0()->add_1($profileActionScriptNodeInterface);
        $this->add_1($profileActionScriptNodeInterface);
    }
    public function removeCondition_1($profileActionScriptNodeInterface) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'removeCondition');
        $this->getProfileActionConditionInterfaceVector_0()->remove_1($profileActionScriptNodeInterface);
        $this->remove_1($profileActionScriptNodeInterface);
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $this->logUtil->putF_3(('HashMap: ' . \JR::s($hashMap->toString_0())), $this, 'toHashMap()');
        return $hashMap;
    }
    public function getProfileActionConditionInterfaceVector_0() {
        return $this->profileActionConditionInterfaceVector;
    }
    public function setProfileActionConditionInterfaceVector_1($profileActionConditionInterfaceVector) {
        $this->profileActionConditionInterfaceVector = $profileActionConditionInterfaceVector;
    }
    public function toXmlNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\input\automation\module\generic\configuration\profile\actions\GenericProfileActionData::$SCRIPT);
        $vector = $this->getProfileActionConditionInterfaceVector_0();
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $profileActionConditionInterface = $vector->get_1($index);
            $node->appendChild_1($profileActionConditionInterface->toXmlNode_1($document));
        }
        return $node;
    }
}

\org\allbinary\input\automation\module\generic\configuration\profile\actions\script\GenericProfileActionScript::jclinit();

