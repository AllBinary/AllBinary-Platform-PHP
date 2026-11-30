<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition;

class BasicProfileActionScriptCondition extends \org\allbinary\input\automation\actions\script\ProfileActionScriptItem implements \org\allbinary\input\automation\actions\script\condition\ProfileActionScriptConditionInterface {
    public $logUtil = null;
    public $profileActionProcessorInterfaceVector = null;
    public $profileActionConditionInterfaceVector = null;
    public static $jci_BasicProfileActionScriptCondition = false;

    public static function jclinit() {
        if (self::$jci_BasicProfileActionScriptCondition) {
            return;
        }
        self::$jci_BasicProfileActionScriptCondition = true;
    }

    public function initFields_BasicProfileActionScriptCondition() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicProfileActionScriptCondition_2($label, $node) {
        $this->jinit_ProfileActionScriptItem_2($label, $node);
        $this->initFields_BasicProfileActionScriptCondition();
        $this->init_0();
        $nodeList = $node->getChildNodes_0();
        $index = 0;
        for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
            $actionItemNode = $nodeList->item_1($index);
            if ((\JR::same($actionItemNode->getNodeType_0(), \org\w3c\dom\Node::$ELEMENT_NODE))) {
                if ((\JV::compareTo_1($actionItemNode->getNodeName_0(), \org\allbinary\input\automation\actions\script\condition\GenericProfileActionScriptConditionData::$NAME) == 0)) {
                    $this->addCondition_1(\org\allbinary\input\automation\actions\script\condition\ProfileActionScriptConditionFactory::getInstance_1($actionItemNode));
                } else if ((\JV::compareTo_1($actionItemNode->getNodeName_0(), \org\allbinary\input\automation\actions\script\condition\processors\input\GenericProfileActionScriptInputData::$NAME) == 0)) {
                    $this->addProcessor_1(\org\allbinary\input\automation\actions\script\condition\processors\input\ProfileActionScriptInputFactory::getInstance_1($actionItemNode));
                } else if ((\JV::compareTo_1($actionItemNode->getNodeName_0(), \org\allbinary\input\automation\module\actions\script\condition\processors\output\GenericProfileActionScriptOutputData::$NAME) == 0)) {
                    $this->addProcessor_1(\org\allbinary\input\automation\module\actions\script\condition\processors\output\ProfileActionScriptOutputFactory::getInstance_1($actionItemNode));
                }
            }
        }
        return $this;
    }
    public function addProcessorNodes_1($node) {
        $nodeList = $node->getChildNodes_0();
        $index = 0;
        for (; ($index < $nodeList->getLength_0()); $index = \JR::i32($index + 1)) {
            $processorActionItemNode = $nodeList->item_1($index);
            if ((\JV::compareTo_1($processorActionItemNode->getNodeName_0(), \org\allbinary\input\automation\actions\script\condition\processors\input\GenericProfileActionScriptInputData::$NAME) == 0)) {
                $this->addProcessor_1(\org\allbinary\input\automation\actions\script\condition\processors\input\ProfileActionScriptInputFactory::getInstance_1($processorActionItemNode));
            } else if ((\JV::compareTo_1($processorActionItemNode->getNodeName_0(), \org\allbinary\input\automation\module\actions\script\condition\processors\output\GenericProfileActionScriptOutputData::$NAME) == 0)) {
                $this->addProcessor_1(\org\allbinary\input\automation\module\actions\script\condition\processors\output\ProfileActionScriptOutputFactory::getInstance_1($processorActionItemNode));
            }
        }
    }
    public function jinit_BasicProfileActionScriptCondition_1($label) {
        $this->jinit_ProfileActionScriptItem_1($label);
        $this->initFields_BasicProfileActionScriptCondition();
        $this->init_0();
        return $this;
    }
    public function init_0() {
        $this->setProfileActionProcessorInterfaceVector_1((new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
        $this->setProfileActionConditionInterfaceVector_1((new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
        $this->getJPopupMenu_0()->add_1($this->getConditionJPopupMenu_0());
        $this->getJPopupMenu_0()->add_1($this->getInputJPopupMenu_0());
        $this->getJPopupMenu_0()->add_1($this->getOutputJPopupMenu_0());
    }
    public function getConditionJPopupMenu_0() {
        $jMenu = (new \org\allbinary\input\automation\actions\script\condition\JMenu())->jinit_JMenu_1(\org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_CONDITION);
        $jMenuItemColorAt = (new \org\allbinary\input\automation\actions\script\condition\JMenuItem())->jinit_JMenuItem_1(\org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_COLOR_AT);
        $jMenuItemAlways = (new \org\allbinary\input\automation\actions\script\condition\JMenuItem())->jinit_JMenuItem_1(\org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_ALWAYS);
        $jMenuItemTimeInterval = (new \org\allbinary\input\automation\actions\script\condition\JMenuItem())->jinit_JMenuItem_1(\org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_TIME_INTERVAL);
        $jMenuItemColorAt->addActionListener_1($this);
        $jMenuItemAlways->addActionListener_1($this);
        $jMenuItemTimeInterval->addActionListener_1($this);
        $jMenu->add_1($jMenuItemColorAt);
        $jMenu->add_1($jMenuItemAlways);
        $jMenu->add_1($jMenuItemTimeInterval);
        return $jMenu;
    }
    public function getInputJPopupMenu_0() {
        $jMenu = (new \org\allbinary\input\automation\actions\script\condition\JMenu())->jinit_JMenu_1(\org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_INPUT);
        $jMenuItemKey = (new \org\allbinary\input\automation\actions\script\condition\JMenuItem())->jinit_JMenuItem_1(\org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_KEY_INPUT);
        $jMenuItemMouse = (new \org\allbinary\input\automation\actions\script\condition\JMenuItem())->jinit_JMenuItem_1(\org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_MOUSE_INPUT);
        $jMenuItemJoystick = (new \org\allbinary\input\automation\actions\script\condition\JMenuItem())->jinit_JMenuItem_1(\org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_JOYSTICK_INPUT);
        $jMenuItemKey->addActionListener_1($this);
        $jMenuItemMouse->addActionListener_1($this);
        $jMenuItemJoystick->addActionListener_1($this);
        $jMenu->add_1($jMenuItemKey);
        $jMenu->add_1($jMenuItemMouse);
        $jMenu->add_1($jMenuItemJoystick);
        return $jMenu;
    }
    public function getOutputJPopupMenu_0() {
        $jMenu = (new \org\allbinary\input\automation\actions\script\condition\JMenu())->jinit_JMenu_1(\org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_OUTPUT);
        $jMenuItemImage = (new \org\allbinary\input\automation\actions\script\condition\JMenuItem())->jinit_JMenuItem_1(\org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_IMAGE_OUTPUT);
        $jMenuItemImage->addActionListener_1($this);
        $jMenu->add_1($jMenuItemImage);
        return $jMenu;
    }
    public function addProcessor_1($profileActionProcessorInterface) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'addInput');
        $this->getProfileActionProcessorInterfaceVector_0()->add_1($profileActionProcessorInterface);
        $this->add_1($profileActionProcessorInterface);
    }
    public function removeProcessor_1($profileActionProcessorInterface) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'removeInput');
        $this->getProfileActionProcessorInterfaceVector_0()->remove_1($profileActionProcessorInterface);
        $this->remove_1($profileActionProcessorInterface);
    }
    public function removeCondition_1($profileActionScriptNodeInterface) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'removeCondition');
        $this->getProfileActionConditionInterfaceVector_0()->remove_1($profileActionScriptNodeInterface);
        $this->remove_1($profileActionScriptNodeInterface);
    }
    public function addCondition_1($profileActionScriptNodeInterface) {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'addCondition');
        $this->getProfileActionConditionInterfaceVector_0()->add_1($profileActionScriptNodeInterface);
        $this->add_1($profileActionScriptNodeInterface);
    }
    public function toXmlNode_1($document) {
        $node = $document->createElement_1(\org\allbinary\input\automation\actions\script\condition\GenericProfileActionScriptConditionData::$NAME);
        $profileActionConditionInterfaceVector = $this->getProfileActionConditionInterfaceVector_0();
        $size = $profileActionConditionInterfaceVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $profileActionConditionInterface = $profileActionConditionInterfaceVector->get_1($index);
            $node->appendChild_1($profileActionConditionInterface->toXmlNode_1($document));
        }
        $profileActionProcessorInterfaceVector = $this->getProfileActionProcessorInterfaceVector_0();
        $size2 = $profileActionProcessorInterfaceVector->size_0();
        $index = 0;
        for (; ($index < $size2); $index = \JR::i32($index + 1)) {
            $profileActionProcessorInterface = $profileActionProcessorInterfaceVector->get_1($index);
            $node->appendChild_1($profileActionProcessorInterface->toXmlNode_1($document));
        }
        return $node;
    }
    public function getProfileActionConditionInterfaceVector_0() {
        return $this->profileActionConditionInterfaceVector;
    }
    public function setProfileActionConditionInterfaceVector_1($profileActionConditionInterfaceVector) {
        $this->profileActionConditionInterfaceVector = $profileActionConditionInterfaceVector;
    }
    public function actionPerformed_1($actionEvent) {
        try {
            parent::actionPerformed_1($actionEvent);
            if ((\JV::compareTo_1($actionEvent->getActionCommand_0(), \org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$DELETE) == 0)) {
                if (($this->getParent_0() instanceof \org\allbinary\input\automation\actions\script\ProfileActionScriptNodeInterface)) {
                    $profileActionScriptNodeInterface = $this->getParent_0();
                    $profileActionScriptNodeInterface->removeCondition_1($this);
                    \org\allbinary\input\automation\actions\script\JTreeInterfaceFactory::getInstance_0()->getJTreeInterface_0()->updateJTree_0();
                }
            } else if ((\JV::compareTo_1($actionEvent->getActionCommand_0(), \org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_COLOR_AT) == 0)) {
                $this->addCondition_1((new \org\allbinary\input\automation\actions\script\condition\ColorAtActionScriptCondition())->jinit_ColorAtActionScriptCondition_0());
                $this->updateTree_0();
            } else if ((\JV::compareTo_1($actionEvent->getActionCommand_0(), \org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_ALWAYS) == 0)) {
                $this->addCondition_1((new \org\allbinary\input\automation\actions\script\condition\AlwaysActionScriptCondition())->jinit_AlwaysActionScriptCondition_0());
                $this->updateTree_0();
            } else if ((\JV::compareTo_1($actionEvent->getActionCommand_0(), \org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_TIME_INTERVAL) == 0)) {
                $this->addCondition_1((new \org\allbinary\input\automation\actions\script\condition\TimeIntervalActionScriptCondition())->jinit_TimeIntervalActionScriptCondition_0());
                $this->updateTree_0();
            } else if ((\JV::compareTo_1($actionEvent->getActionCommand_0(), \org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_KEY_INPUT) == 0)) {
                $this->addProcessor_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\KeyboardActionScriptInput())->jinit_KeyboardActionScriptInput_0());
                $this->updateTree_0();
            } else if ((\JV::compareTo_1($actionEvent->getActionCommand_0(), \org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_MOUSE_INPUT) == 0)) {
                $this->addProcessor_1((new \org\allbinary\input\automation\actions\script\condition\processors\input\MouseActionScriptInput())->jinit_MouseActionScriptInput_0());
                $this->updateTree_0();
            } else if ((\JV::compareTo_1($actionEvent->getActionCommand_0(), \org\allbinary\input\automation\actions\script\ProfileActionScriptItem::$NEW_IMAGE_OUTPUT) == 0)) {
                $this->addProcessor_1((new \org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutput())->jinit_ImageActionScriptOutput_0());
                $this->updateTree_0();
            }
        } catch (\Throwable $jxN76094) {
            $jcN76094 = \JR::caught($jxN76094);
            if (($jcN76094 instanceof \java\lang\Exception)) {
                $e = $jcN76094;
            $this->logUtil->put_4('Error', $this, 'actionPerformed', $e);
            } else {
                throw $jxN76094;
            }
        }
    }
    public function getProfileActionProcessorInterfaceVector_0() {
        return $this->profileActionProcessorInterfaceVector;
    }
    public function setProfileActionProcessorInterfaceVector_1($profileActionProcessorInterfaceVector) {
        $this->profileActionProcessorInterfaceVector = $profileActionProcessorInterfaceVector;
    }
    public function updateTree_0() {
        \org\allbinary\input\automation\actions\script\JTreeInterfaceFactory::getInstance_0()->getJTreeInterface_0()->updateJTree_0();
        $treePath = (new \javax\swing\tree\TreePath())->jinit_TreePath_1($this);
        \org\allbinary\input\automation\actions\script\JTreeInterfaceFactory::getInstance_0()->getJTreeInterface_0()->getActionScriptJTree_0()->expandPath_1($treePath);
    }
    public function shouldProcess_1($frame) {
        $profileActionConditionInterfaceVector = $this->getProfileActionConditionInterfaceVector_0();
        $size = $profileActionConditionInterfaceVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $profileActionScriptConditionInterface = $profileActionConditionInterfaceVector->get_1($index);
            if ((!$profileActionScriptConditionInterface->shouldProcess_1($frame))) {
                return false;
            }
        }
        return true;
    }
    public function process_1($frame) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Start - Processing ')->appendint_1($this->getProfileActionProcessorInterfaceVector_0()->size_0())->append_1(' inputs')->toString_0(), $this, $this->commonStrings->PROCESS);
        $profileActionProcessorInterfaceVector = $this->getProfileActionProcessorInterfaceVector_0();
        $size = $profileActionProcessorInterfaceVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $profileActionScriptProcessorInterface = $profileActionProcessorInterfaceVector->get_1($index);
            $profileActionScriptProcessorInterface->process_1($frame);
        }
    }
}

\org\allbinary\input\automation\actions\script\condition\BasicProfileActionScriptCondition::jclinit();

