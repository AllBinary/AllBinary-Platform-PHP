<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\game;

class GraphicsAnalysisUtil extends \java\lang\Object_ {
    public static $jci_GraphicsAnalysisUtil = false;
    public static $MAX = 122;

    public static function jclinit() {
        if (self::$jci_GraphicsAnalysisUtil) {
            return;
        }
        self::$jci_GraphicsAnalysisUtil = true;
    }

    public function initFields_GraphicsAnalysisUtil() {
        return $this;
    }
    public function jinit_GraphicsAnalysisUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_GraphicsAnalysisUtil();
        return $this;
    }
    public static function getNominator_4($bufferedImage, $min_x, $max_x, $y) {
        $index = \JN::intValue_0($max_x);
        for (; ($index > \JN::intValue_0($min_x)); $index = \JR::i32($index - 1)) {
            $colorInteger = \java\lang\Integer::valueOf_1($bufferedImage->getRGB_2($index, \JN::intValue_0($y)));
            $automaticCacheInterface = \org\allbinary\graphics\color\ColorCacheFactory::getInstance_0();
            $colorCacheable = $automaticCacheInterface->get_1($colorInteger);
            $color = $colorCacheable->getColor_0();
            if (((($color->getRed_0() < self::$MAX) && ($color->getGreen_0() < self::$MAX)) && ($color->getBlue_0() < self::$MAX))) {
            } else {
                return ((float) (\JR::i32($index - \JN::intValue_0($min_x))));
            }
        }
        return 0.0;
    }
}

\org\allbinary\input\automation\module\game\GraphicsAnalysisUtil::jclinit();

