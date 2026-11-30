<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class LocalPlayerInputIdFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $MAX_NUMBER_OF_PLAYERS = 0;
    public $MAX_FAST_DEVICEID = 0;
    public $deviceIdToplayerId = null;
    public $playerIdToDeviceId = null;
    public $playersInPlay = null;
    public $totalDevicesMapped = 0;
    public static $jci_LocalPlayerInputIdFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LocalPlayerInputIdFactory) {
            return;
        }
        self::$jci_LocalPlayerInputIdFactory = true;
        self::$instance = (new \org\allbinary\game\input\LocalPlayerInputIdFactory())->jinit_LocalPlayerInputIdFactory_0();
    }

    public function initFields_LocalPlayerInputIdFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->MAX_NUMBER_OF_PLAYERS = 6;
        $this->MAX_FAST_DEVICEID = 65;
        $this->deviceIdToplayerId = \JR::newArray($this->MAX_FAST_DEVICEID, 0);
        $this->playerIdToDeviceId = \JR::newArray($this->MAX_NUMBER_OF_PLAYERS, 0);
        $this->playersInPlay = \JR::newArray($this->MAX_NUMBER_OF_PLAYERS, false);
        $this->totalDevicesMapped = 0;
        return $this;
    }
    public function jinit_LocalPlayerInputIdFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LocalPlayerInputIdFactory();
        $index = \JR::i32(\count($this->deviceIdToplayerId) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $this->deviceIdToplayerId[$index] = -1;
        }
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getDeviceId_1($playerInputId) {
        return $this->playerIdToDeviceId[$playerInputId];
    }
    public function getPlayerForDevice_1($deviceId) {
        $index = 0;
        if (($deviceId < $this->MAX_FAST_DEVICEID)) {
            $playerInputId = $this->deviceIdToplayerId[$deviceId];
            if (($playerInputId != -1)) {
                return $playerInputId;
            }
        } else {
            $index = \JR::i32($this->totalDevicesMapped - 1);
            for (; ($index >= 0); $index = \JR::i32($index - 1)) {
                if (($this->playerIdToDeviceId[$index] == $deviceId)) {
                    return $index;
                }
            }
        }
        $index = $this->totalDevicesMapped;
        if (($deviceId < $this->MAX_FAST_DEVICEID)) {
            $this->deviceIdToplayerId[$deviceId] = $index;
        } else {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Added DeviceId: ')->appendint_1($deviceId)->append_1(' beyond fast Id list')->toString_0(), $this, 'getPlayerForDevice');
        }
        $this->playerIdToDeviceId[$index] = $deviceId;
        \org\allbinary\game\input\analog\AnalogLocationInputFactory::getInstance_0()->addPlayer_1($this->totalDevicesMapped);
        $this->totalDevicesMapped = \JR::i32($this->totalDevicesMapped + 1);
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Added DeviceId: ')->appendint_1($deviceId)->append_1(' at: ')->appendint_1($index)->append_1(' Total: ')->appendint_1($this->totalDevicesMapped)->toString_0(), $this, 'getPlayerForDevice');
        return $index;
    }
    public function getTotalDevicesInPlay_0() {
        $total = 0;
        $index = \JR::i32($this->totalDevicesMapped - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            if (($this->playersInPlay[$index] == true)) {
                $total = \JR::i32($total + 1);
            }
        }
        return $total;
    }
    public function isPlayerInPlay_1($playerInputId) {
        return $this->playersInPlay[$playerInputId];
    }
    public function setPlayerInPlay_1($playerInputId) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Setting PlayerInPlay with playerInputId: ')->appendint_1($playerInputId)->toString_0(), $this, 'setPlayerInPlay');
        $this->playersInPlay[$playerInputId] = true;
    }
    public function setPlayerOutOfPlay_1($playerInputId) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Setting PlayerOutOfPlay with playerInputId: ')->appendint_1($playerInputId)->toString_0(), $this, 'setPlayerOutOfPlay');
        $this->playersInPlay[$playerInputId] = false;
    }
    public function getPlayersInPlay_0() {
        return $this->playersInPlay;
    }
}

\org\allbinary\game\input\LocalPlayerInputIdFactory::jclinit();

