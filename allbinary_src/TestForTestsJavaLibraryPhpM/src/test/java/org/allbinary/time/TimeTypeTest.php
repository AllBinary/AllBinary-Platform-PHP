<?php
// Generated Code Do Not Modify
namespace org\allbinary\time;

class TimeTypeTest extends \java\lang\Object_ {
    public static $jci_TimeTypeTest = false;

    public static function jclinit() {
        if (self::$jci_TimeTypeTest) {
            return;
        }
        self::$jci_TimeTypeTest = true;
    }

    public function initFields_TimeTypeTest() {
        return $this;
    }

    public function jinit_TimeTypeTest_0() {
        $this->jinit_Object_0();
        $this->initFields_TimeTypeTest();
        return $this;
    }
    public static function millisForHourLocal_1($hour) {
        $cal = \java\util\Calendar::getInstance_0();
        $cal->set_2(\java\util\Calendar::$HOUR_OF_DAY, $hour);
        $cal->set_2(\java\util\Calendar::$MINUTE, 0);
        $cal->set_2(\java\util\Calendar::$SECOND, 0);
        $cal->set_2(\java\util\Calendar::$MILLISECOND, 0);
        return $cal->getTimeInMillis_0();
    }
    public function isNight_returnsTrue_for_hours_less_than_6_0() {
        foreach (\JR::iter(\JR::arr([0, 1, 2, 3, 4, 5])) as $h) {
            $util = (new \org\allbinary\time\TimeTypeTest_TestableTimeTypeUtil())->jinit_TimeTypeTest_TestableTimeTypeUtil_1($h);
            \org\junit\jupiter\api\Assertions::assertTrue_2($util->isNight_0(), ('Expected night for hour=' . ($h)));
        }
    }
    public function isNight_returnsTrue_for_hours_greater_than_18_0() {
        foreach (\JR::iter(\JR::arr([19, 20, 21, 22, 23])) as $h) {
            $util = (new \org\allbinary\time\TimeTypeTest_TestableTimeTypeUtil())->jinit_TimeTypeTest_TestableTimeTypeUtil_1($h);
            \org\junit\jupiter\api\Assertions::assertTrue_2($util->isNight_0(), ('Expected night for hour=' . ($h)));
        }
    }
    public function isNight_returnsFalse_for_boundary_hours_6_and_18_0() {
        foreach (\JR::iter(\JR::arr([6, 18])) as $h) {
            $util = (new \org\allbinary\time\TimeTypeTest_TestableTimeTypeUtil())->jinit_TimeTypeTest_TestableTimeTypeUtil_1($h);
            \org\junit\jupiter\api\Assertions::assertFalse_2($util->isNight_0(), ('Expected day for boundary hour=' . ($h)));
        }
    }
    public function getNightOrDay_returns_expected_label_0() {
        $nightUtil = (new \org\allbinary\time\TimeTypeTest_TestableTimeTypeUtil())->jinit_TimeTypeTest_TestableTimeTypeUtil_1(0);
        \org\junit\jupiter\api\Assertions::assertEquals_2($nightUtil->NIGHT, $nightUtil->getNightOrDay_0());
        $dayUtil = (new \org\allbinary\time\TimeTypeTest_TestableTimeTypeUtil())->jinit_TimeTypeTest_TestableTimeTypeUtil_1(12);
        \org\junit\jupiter\api\Assertions::assertEquals_2($dayUtil->DAY, $dayUtil->getNightOrDay_0());
    }
    public function getHourOfDay_long_converts_epoch_to_local_hour_0() {
        $util = (new \org\allbinary\time\TimeTypeUtil())->jinit_TimeTypeUtil_0();
        foreach (\JR::iter(\JR::arr([0, 6, 12, 18, 23])) as $h) {
            $millis = \org\allbinary\time\TimeTypeTest::millisForHourLocal_1($h);
            \org\junit\jupiter\api\Assertions::assertEquals_3($h, $util->getHourOfDay_1($millis), ('Hour mismatch for h=' . ($h)));
        }
    }
    public function isNight_long_expected_ranges_0() {
        $util = (new \org\allbinary\time\TimeTypeUtil())->jinit_TimeTypeUtil_0();
        foreach (\JR::iter(\JR::arr([0, 1, 2, 3, 4, 5, 19, 20, 21, 22, 23])) as $h) {
            $millis = \org\allbinary\time\TimeTypeTest::millisForHourLocal_1($h);
            \org\junit\jupiter\api\Assertions::assertTrue_2($util->isNight_1($millis), ('Expected night for hour=' . ($h)));
        }
        foreach (\JR::iter(\JR::arr([6, 7, 12, 18])) as $h) {
            $millis = \org\allbinary\time\TimeTypeTest::millisForHourLocal_1($h);
            \org\junit\jupiter\api\Assertions::assertFalse_2($util->isNight_1($millis), ('Expected day for hour=' . ($h)));
        }
    }
    public function getNightOrDay_long_consistency_0() {
        $util = (new \org\allbinary\time\TimeTypeUtil())->jinit_TimeTypeUtil_0();
        $nightMillis = \org\allbinary\time\TimeTypeTest::millisForHourLocal_1(0);
        $dayMillis = \org\allbinary\time\TimeTypeTest::millisForHourLocal_1(12);
        \org\junit\jupiter\api\Assertions::assertEquals_2($util->NIGHT, $util->getNightOrDay_1($nightMillis));
        \org\junit\jupiter\api\Assertions::assertEquals_2($util->DAY, $util->getNightOrDay_1($dayMillis));
    }
    public function boundaries_day_for_long_based_api_0() {
        $util = (new \org\allbinary\time\TimeTypeUtil())->jinit_TimeTypeUtil_0();
        foreach (\JR::iter(\JR::arr([6, 18])) as $h) {
            $millis = \org\allbinary\time\TimeTypeTest::millisForHourLocal_1($h);
            \org\junit\jupiter\api\Assertions::assertFalse_1($util->isNight_1($millis));
            \org\junit\jupiter\api\Assertions::assertEquals_2($util->DAY, $util->getNightOrDay_1($millis));
        }
    }
    public function constants_accessible_and_stable_0() {
        $util = (new \org\allbinary\time\TimeTypeUtil())->jinit_TimeTypeUtil_0();
        \org\junit\jupiter\api\Assertions::assertEquals_2('Night', $util->NIGHT);
        \org\junit\jupiter\api\Assertions::assertEquals_2('Day', $util->DAY);
    }
    public function getInstance_returns_same_singleton_0() {
        $a = \org\allbinary\time\TimeTypeUtil::getInstance_0();
        $b = \org\allbinary\time\TimeTypeUtil::getInstance_0();
        \org\junit\jupiter\api\Assertions::assertSame_2($a, $b);
    }
}

class TimeTypeTest_TestableTimeTypeUtil extends \org\allbinary\time\TimeTypeUtil {
    public $hour = 0;
    public static $jci_TimeTypeTest_TestableTimeTypeUtil = false;

    public static function jclinit() {
        if (self::$jci_TimeTypeTest_TestableTimeTypeUtil) {
            return;
        }
        self::$jci_TimeTypeTest_TestableTimeTypeUtil = true;
    }

    public function initFields_TimeTypeTest_TestableTimeTypeUtil() {
        return $this;
    }
        public function jinit_TimeTypeTest_TestableTimeTypeUtil_1($hour) {
            $this->jinit_TimeTypeUtil_0();
            $this->initFields_TimeTypeTest_TestableTimeTypeUtil();
            $this->hour = $hour;
            return $this;
        }
        public function getHourOfDay_0() {
            return $this->hour;
        }
}

\org\allbinary\time\TimeTypeTest::jclinit();
\org\allbinary\time\TimeTypeTest_TestableTimeTypeUtil::jclinit();

