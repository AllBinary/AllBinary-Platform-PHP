<?php
// Generated Code Do Not Modify
namespace org\allbinary\android;

class NullParcelable extends \java\lang\Object_ implements \android\os\Parcelable {
    public static $jci_NullParcelable = false;
    public static $NULL_PARCELABLE = null;

    public static function jclinit() {
        if (self::$jci_NullParcelable) {
            return;
        }
        self::$jci_NullParcelable = true;
        self::$NULL_PARCELABLE = (new \org\allbinary\android\NullParcelable())->jinit_NullParcelable_0();
    }

    public function initFields_NullParcelable() {
        return $this;
    }

    public function jinit_NullParcelable_0() {
        $this->jinit_Object_0();
        $this->initFields_NullParcelable();
        return $this;
    }
    public function describeContents_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
    public function writeToParcel_2($dest, $flags) {
    }
}

\org\allbinary\android\NullParcelable::jclinit();

