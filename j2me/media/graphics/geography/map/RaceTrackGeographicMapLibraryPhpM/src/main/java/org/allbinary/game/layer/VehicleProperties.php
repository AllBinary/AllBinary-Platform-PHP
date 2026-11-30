<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class VehicleProperties extends \java\lang\Object_ {
    public $velocityProperties = null;
    public $vehicleFrictionProperties = null;
    public static $jci_VehicleProperties = false;

    public static function jclinit() {
        if (self::$jci_VehicleProperties) {
            return;
        }
        self::$jci_VehicleProperties = true;
    }

    public function initFields_VehicleProperties() {
        return $this;
    }
    public function jinit_VehicleProperties_2($velocityProperties, $vehicleFrictionProperties) {
        $this->jinit_Object_0();
        $this->initFields_VehicleProperties();
        $this->velocityProperties = $velocityProperties;
        $this->vehicleFrictionProperties = $vehicleFrictionProperties;
        return $this;
    }
    public function getVehicleFrictionProperties_0() {
        return $this->vehicleFrictionProperties;
    }
    public function setVehicleFrictionProperties_1($vehicleFrictionProperties) {
        $this->vehicleFrictionProperties = $vehicleFrictionProperties;
    }
    public function getVelocityProperties_0() {
        return $this->velocityProperties;
    }
}

\org\allbinary\game\layer\VehicleProperties::jclinit();

