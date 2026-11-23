<?php

function yvts_coursemanager_render($attributes) {
	global $yvts_prefix;
    //$attributes
    $targetYear = date("Y");

    if ((isset($attributes["year"])) && ($attributes["year"] > 1970) && ($attributes["year"] < 2050)) {
        $targetYear = $attributes["year"];
    }

	$text_default ="Apply for this course";
	 $yvts_text_scheduled=get_option("yvts_text_scheduled");
    if ($yvts_text_scheduled == false) { $yvts_text_scheduled = $text_default; };
	 $yvts_text_unscheduled=get_option("yvts_text_unscheduled");
    if ($yvts_text_unscheduled == false) { $yvts_text_unscheduled = $text_default; };
	 $yvts_text_fullybooked=get_option("yvts_text_fullybooked");
    if ($yvts_text_fullybooked == false) { $yvts_text_fullybooked = $text_default; };
	 $yvts_text_scheduled_choose=get_option("yvts_text_scheduled_choose");
    if ($yvts_text_scheduled_choose == false) { $yvts_text_scheduled_choose = $text_default; };
	

    $applicationpage = get_option("yvts_coursemanager_application_page");

    $courses = yvts_courseRunning::getCoursesRunning($targetYear);

    $schedule = "";

  // var_dump($courses);

    $currentCourse = "-";
	$currentLevel = "-";

     if (count($courses) > 0) { 
	  if (isset($yvts_prefix)) {
		  $yvts_prefix = $yvts_prefix."a";
	  } else {
		$yvts_prefix = "a";
	  }
	  $currentsubheading = "";
	for($i = 0; $i < count($courses); $i++) {
		//if ($courses[$i]->coursename != $currentCourse) {
		//	$currentCourse = $courses[$i]->coursename;
		//	$schedule = $schedule .  "<div class=\"yvts_course\"><h2>" . $courses[$i]->coursename . " <span class=\"yvts_course_description\">" . $courses[$i]->coursedesc . "</span> //</h2></div>";
      //  }
        //  if ($courses[$i]->levelname != $currentLevel) {
        if ($courses[$i]->coursename != $currentCourse) {

            if ($i > 0) { $schedule = $schedule . "</table>"; }
            //start table
            $schedule = $schedule . "<table class=\"yvts_courseRunning\" id=\"yvts_courseRunning-$yvts_prefix$i-short\" style=\"display:block\">";

            $tableheading = "";
			$longdescriptionrow = "";
			if (($courses[$i]->courselongdesc != null) && (strlen($courses[$i]->courselongdesc) > 0)) {
				$longdescriptionrow = "<tr><td class=\"yvts_courseRunning_textblock\" colspan=\"2\">" . $courses[$i]->courselongdesc . "</td></tr>";
			}
           // if ($currentLevel != "-") { $schedule = $schedule .  "</table>"; }
            $currentLevel = $courses[$i]->levelname;
			$currentCourse = $courses[$i]->coursename;
            $tableheading = $tableheading .  "<tr><th><a onclick=\"document.getElementById('yvts_courseRunning-$yvts_prefix$i').style.display='block';document.getElementById('yvts_courseRunning-$yvts_prefix$i-short').style.display='none';document.getElementById('yvts_courseRunning-collapse-$yvts_prefix$i').style.display='block'; return false; \" href=\"#\"> " . $courses[$i]->coursename . "  <span class=\"yvts_course_description\"> " . $courses[$i]->coursedesc . "</span></a><span class=\"yvts_courseRunning_collapselink\" id=\"yvts_courseRunning-collapse-$yvts_prefix$i\" style=\"display: none\"><br /><a href=\"#\" onclick=\"document.getElementById('yvts_courseRunning-$yvts_prefix$i').style.display='none';document.getElementById('yvts_courseRunning-$yvts_prefix$i-short').style.display='block'; document.getElementById('yvts_courseRunning-collapse-$yvts_prefix$i').style.display='none'; return false;\">Collapse</a></span></th><th>";
            $tableheading = $tableheading .  "</th></tr>";

            $schedule = $schedule . $tableheading;
            $schedule = $schedule . $longdescriptionrow;
            $schedule = $schedule . "</table>";

            $schedule = $schedule . "<table class=\"yvts_courseRunning\" id=\"yvts_courseRunning-$yvts_prefix$i\" style=\"display:none\">";

            $tableheading = "";
           // if ($currentLevel != "-") { $schedule = $schedule .  "</table>"; }
            $currentLevel = $courses[$i]->levelname;
			$currentCourse = $courses[$i]->coursename;
			$currentsubheading = "";
            $tableheading = $tableheading .  "<tr><th>" . $courses[$i]->coursename . "  <span class=\"yvts_course_description\"> " . $courses[$i]->coursedesc . "</span></th><th>"; // used to include " . $courses[$i]->levelname . "


			$displayPrice = -1;
			$totalPriceCourses = 0;
			$totalPricedUpCourses = 0;
			$samePriceCheck = -1;
			$samePriceCheckall = -1;

			for ($pricechecki = $i; (($courses[$pricechecki]->coursename == $currentCourse) && ($pricechecki < count($courses))); $pricechecki++) {
				$totalPriceCourses++;
				if ($courses[$pricechecki]->price > 0) {
				$totalPricedUpCourses++;
				if (($samePriceCheckall == -1) || ($samePriceCheckall == $courses[$pricechecki]->price)) {
						//This price is either the first or the same as the first course. All courses.
						$samePriceCheckall = $courses[$pricechecki]->price;
					} else {
						//this price is not the same
						$samePriceCheckall = -2;
					}
				if ($courses[$pricechecki]->endtimeU > 1000000) { //only check prices for dated courses
				if (($samePriceCheck == -1) || ($samePriceCheck == $courses[$pricechecki]->price)) {
						//This price is either the first or the same as the first course. Ignore non-dated courses, they are expected to be different pricing
						$samePriceCheck = $courses[$pricechecki]->price;
					} else {
						//this price is not the same
						$samePriceCheck = -2;
					}
				}
				}
			}
			if ($totalPricedUpCourses == 0) { $displayPrice = $courses[$i]->levelprice;
			} elseif ($samePriceCheckall > 0) {
				$displayPrice = $samePriceCheckall;
				$samePriceCheck = $samePriceCheckall;
			} elseif ($samePriceCheck > 0) {
				$displayPrice = $samePriceCheck;
			}
            if ($displayPrice > 0) {
                $tableheading = $tableheading .  "&pound;" . number_format($displayPrice,0,".",",");
            } else {
				$tableheading = $tableheading .  "Prices available upon request";
            }
            $tableheading = $tableheading .  "</th></tr>";

            $schedule = $schedule . $tableheading;
            $schedule = $schedule . $longdescriptionrow;
			//$schedule = $schedule .  "<div class=\"yvts_level\">Level: " . $courses[$i]->levelname . "</div>";
        }
		$thislevelsubheading = $courses[$i]->subheading;
		if ($thislevelsubheading != $currentsubheading) {
			//this subheading is new, display it.
			$schedule = $schedule . "<tr><td colspan=\"2\"><b>" . $thislevelsubheading . "</b></td></tr>";
			$currentsubheading = $thislevelsubheading;
		} //else none or a repeat.
		
      //  $schedule = $schedule . "<tr><td colspan=\"2\">" . print_r($courses[$i],true) . "</td></tr>";
		if ($courses[$i]->endtimeU > 1000000) {
            $schedule = $schedule .  "<tr><td>";
            $schedule = $schedule .  $courses[$i]->note;
            if (strlen($courses[$i]->leveldesc) > 0) { $schedule = $schedule . " <span class=\"yvts_level_description\">" . $courses[$i]->leveldesc . "</span>"; }
			if (($totalPricedUpCourses > 0) && ($samePriceCheck < 0)) { //courses have prices, but they're not all the same in this block
					if ($courses[$i]->price > 0) {
						$schedule = $schedule . " <span class=\"yvts_course_price\">&pound;" . number_format($courses[$i]->price,0,".",",") . "</span>";
					} else {
						$schedule = $schedule . " <span class=\"yvts_course_price\">&pound;" . number_format($courses[$i]->levelprice,0,".",",") . "</span>";
					}
			}
            if (($applicationpage != false) && ($courses[$i]->starttimeU > date("U"))) {
					if ($courses[$i]->fullybooked) {
						 $schedule = $schedule .  " " . $yvts_text_fullybooked . " ";
					} else {
						$schedule = $schedule .  " <a href=\"" . add_query_arg("yvtscourse",$courses[$i]->courseRunning_ID,$applicationpage) . "\">";
						if ($courses[$i]->choosedaywithin == 1) {
							$schedule = $schedule . $yvts_text_scheduled_choose;
						} else { 
							$schedule = $schedule . $yvts_text_scheduled;
						}
						$schedule = $schedule .".</a>";
					}
            };
            $schedule = $schedule .  "</td><td>";
            $schedule = $schedule .  date("d M",$courses[$i]->starttimeU) . " to " . date("d M",$courses[$i]->endtimeU);
            $schedule = $schedule .  "</td></tr>";
            // date("d-m-Y \(l",$courses[$i]->starttimeU) . " of week " . date("W",$courses[$i]->starttimeU) . ") to "  . date("d-m-Y \(l",$courses[$i]->endtimeU) . " of week " . date("W",$courses[$i]->endtimeU) . ") running for " . round($courses[$i]->days) . " days";
		} else {
            $schedule = $schedule .  "<tr><td colspan=\"2\">";
			$courseWord = $courses[$i]->levelname;
            if (strlen($courses[$i]->leveldesc) > 0) { $courseWord = $courseWord . " <span class=\"yvts_level_description\">" . $courses[$i]->leveldesc . "</span>"; }
			if (($totalPricedUpCourses > 0) && ($samePriceCheck < 0)) { //courses have prices, but they're not all the same in this block
					if ($courses[$i]->price > 0) {
						$courseWord = $courseWord . " <span class=\"yvts_course_price\">&pound;" . number_format($courses[$i]->price,0,".",",") . "</span>";
					} else {
						$courseWord = $courseWord . " <span class=\"yvts_course_price\">&pound;" . number_format($courses[$i]->levelprice,0,".",",") . "</span>";
					}
			}
			$yvts_text_requestschedule=get_option("yvts_text_requestschedule");
			if ($yvts_text_requestschedule == false) { $yvts_text_requestschedule = "[name] are scheduled on demand"; }
            $schedule = $schedule . str_replace("[name]",$courseWord,$yvts_text_requestschedule);
            if (($applicationpage != false) && (date("Y",$courses[$i]->starttimeU) >= date("Y"))) {
                $schedule = $schedule .  " <a href=\"" . add_query_arg("yvtscourse",$courses[$i]->courseRunning_ID,$applicationpage) . "\">" . $yvts_text_unscheduled . ".</a>";
            }/* else {
                $schedule = $schedule .  "Year of course: " . date("Y",$courses[$i]->starttimeU) . " -  Year of now: " . date("Y") . " and  application page is " . $applicationpage;
            }*/
            $schedule = $schedule .  "</td></tr>";
        }
	}
	 $schedule = $schedule .  "</table>";
	 }
	 

	return $schedule;

}

?>
