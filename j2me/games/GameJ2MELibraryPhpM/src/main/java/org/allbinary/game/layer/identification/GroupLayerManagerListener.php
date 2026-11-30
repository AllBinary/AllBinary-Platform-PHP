<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\identification;

class GroupLayerManagerListener extends \org\allbinary\layer\event\LayerManagerEventListener {
    public $logUtil = null;
    public $list = null;
    public static $jci_GroupLayerManagerListener = false;
    public static $SINGLETON = null;

    public static function jclinit() {
        if (self::$jci_GroupLayerManagerListener) {
            return;
        }
        self::$jci_GroupLayerManagerListener = true;
        self::$SINGLETON = (new \org\allbinary\game\layer\identification\GroupLayerManagerListener())->jinit_GroupLayerManagerListener_0();
    }

    public function initFields_GroupLayerManagerListener() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$SINGLETON;
    }
    public function jinit_GroupLayerManagerListener_0() {
        $this->jinit_LayerManagerEventListener_0();
        $this->initFields_GroupLayerManagerListener();
        \org\allbinary\layer\event\LayerManagerEventHandler::getInstance_0()->addListener_1($this);
        return $this;
    }
    public function clear_0() {
        $groupList = null;
        $size = $this->list->size_0();
        $index = \JR::i32($size - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $groupList = $this->list->objectArray[$index];
            $groupList->clear_0();
        }
    }
    public function getGroupSizeFromInterface_1($groupInterfaceCompositeInterface) {
        $groupInterfaceArray = $groupInterfaceCompositeInterface->getGroupInterface_0();
        return $this->getGroupSize_1($groupInterfaceArray[0]);
    }
    public function getGroupSize_1($groupInterface) {
        $id = $groupInterface->getGroupId_0();
        return $this->getGroupSizeById_1($id);
    }
    public function getList_1($groupInterface) {
        $id = $groupInterface->getGroupId_0();
        return $this->getListById_1($id);
    }
    public function getListById_1($groupId) {
        $groupList = $this->list->objectArray[$groupId];
        return $groupList;
    }
    public function getGroupSizeById_1($groupId) {
        $groupList = $this->list->objectArray[$groupId];
        $size = $groupList->size_0();
        return $size;
    }
    public function areAllOtherGroupsEmpty_1($groupInterface) {
        $id = $groupInterface->getGroupId_0();
        $size = $this->list->size_0();
        $index = \JR::i32($size - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            if (($id != $index)) {
                $groupSize = $this->getGroupSizeById_1($index);
                if (($groupSize != 0)) {
                    $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Group Size: ')->appendint_1($groupSize)->toString_0(), $this, 'areAllOtherGroupsEmpty');
                    return false;
                }
            }
        }
        return true;
    }
    public function isIdInList_2($id, $excludeGroupList) {
        $size = $excludeGroupList->size_0();
        $groupInterfaceArray = null;
        $groupInterface = null;
        $groupId = 0;
        $index = \JR::i32($size - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $groupInterfaceArray = $excludeGroupList->objectArray[$index];
            $size2 = \count($groupInterfaceArray);
            $index2 = 0;
            for (; ($index2 < $size2); $index2 = \JR::i32($index2 + 1)) {
                $groupInterface = $groupInterfaceArray[$index2];
                $groupId = $groupInterface->getGroupId_0();
                if (($groupId == $id)) {
                    return true;
                }
            }
        }
        return false;
    }
    public function areAllOtherGroupsLessThan_2($excludeGroupList, $maxSize) {
        $size = $this->list->size_0();
        $index = \JR::i32($size - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            if ((!$this->isIdInList_2($index, $excludeGroupList))) {
                $groupSize = $this->getGroupSizeById_1($index);
                if (($groupSize >= $maxSize)) {
                    return false;
                }
            }
        }
        return true;
    }
    public function init_1($total) {
        while (($this->list->size_0() <= \JR::i32($total + 1))) {
            $this->list->add_1((new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
        }
    }
    public function onEvent_1($eventObject) {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function onCreateLayerManagerEvent_1($layerManagerEvent) {
        $layerInterface = $layerManagerEvent->getLayerInterface_0();
        $groupInterfaceArray = $layerInterface->getGroupInterface_0();
        $size = \count($groupInterfaceArray);
        $id = 0;
        $groupList = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $id = $groupInterfaceArray[$index]->getGroupId_0();
            $groupList = $this->list->objectArray[$id];
            if (($groupList === null)) {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('id: ')->appendint_1($id)->toString_0(), $this, 'onCreateLayerManagerEvent');
            }
            if ((!$groupList->contains_1($layerInterface))) {
                $groupList->add_1($layerInterface);
            } else {
            }
        }
    }
    public function onDeleteLayerManagerEvent_1($layerManagerEvent) {
        $layerInterface = $layerManagerEvent->getLayerInterface_0();
        $groupInterfaceArray = $layerInterface->getGroupInterface_0();
        $size = \count($groupInterfaceArray);
        $id = 0;
        $groupList = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $id = $groupInterfaceArray[$index]->getGroupId_0();
            $groupList = $this->list->objectArray[$id];
            $groupList->remove_1($layerInterface);
        }
    }
    public function log_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $GROUP = 'Group: ';
        $SPACE = \org\allbinary\string\CommonSeps::getInstance_0()->SPACE;
        $TOTAL_LABEL = \org\allbinary\string\CommonLabels::getInstance_0()->TOTAL_LABEL;
        $size = $this->list->size_0();
        $index = \JR::i32($size - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $groupList = $this->list->objectArray[$index];
            $stringBuffer->append_1($GROUP);
            $stringBuffer->appendint_1($index);
            $stringBuffer->append_1($SPACE);
            $stringBuffer->append_1($TOTAL_LABEL);
            $stringBuffer->appendint_1($groupList->size_0());
            $stringBuffer->append_1($SPACE);
        }
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'log');
    }
}

\org\allbinary\game\layer\identification\GroupLayerManagerListener::jclinit();

