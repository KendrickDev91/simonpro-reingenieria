<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "eventoinfo.php" ?>
<?php include "userfn7.php" ?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php

// Create page object
$evento_view = new cevento_view();
$Page =& $evento_view;

// Page init
$evento_view->Page_Init();

// Page main
$evento_view->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($evento->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var evento_view = new ew_Page("evento_view");

// page properties
evento_view.PageID = "view"; // page ID
evento_view.FormID = "feventoview"; // form ID
var EW_PAGE_ID = evento_view.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
evento_view.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
evento_view.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
evento_view.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<?php } ?>
<p><span class="phpmaker"><?php echo $Language->Phrase("View") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $evento->TableCaption() ?>
<br><br>
<?php if ($evento->Export == "") { ?>
<a href="<?php echo $evento_view->ListUrl ?>"><?php echo $Language->Phrase("BackToList") ?></a>&nbsp;
<a href="<?php echo $evento_view->EditUrl ?>"><?php echo $Language->Phrase("ViewPageEditLink") ?></a>&nbsp;
<?php } ?>
</span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$evento_view->ShowMessage();
?>
<p>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($evento->eve_dep_cod->Visible) { // eve_dep_cod ?>
	<tr<?php echo $evento->eve_dep_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_dep_cod->FldCaption() ?></td>
		<td<?php echo $evento->eve_dep_cod->CellAttributes() ?>>
<div<?php echo $evento->eve_dep_cod->ViewAttributes() ?>><?php echo $evento->eve_dep_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_prv_cod->Visible) { // eve_prv_cod ?>
	<tr<?php echo $evento->eve_prv_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_prv_cod->FldCaption() ?></td>
		<td<?php echo $evento->eve_prv_cod->CellAttributes() ?>>
<div<?php echo $evento->eve_prv_cod->ViewAttributes() ?>><?php echo $evento->eve_prv_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_mun_cod->Visible) { // eve_mun_cod ?>
	<tr<?php echo $evento->eve_mun_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_mun_cod->FldCaption() ?></td>
		<td<?php echo $evento->eve_mun_cod->CellAttributes() ?>>
<div<?php echo $evento->eve_mun_cod->ViewAttributes() ?>><?php echo $evento->eve_mun_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_com_cod->Visible) { // eve_com_cod ?>
	<tr<?php echo $evento->eve_com_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_com_cod->FldCaption() ?></td>
		<td<?php echo $evento->eve_com_cod->CellAttributes() ?>>
<div<?php echo $evento->eve_com_cod->ViewAttributes() ?>><?php echo $evento->eve_com_cod->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_lug->Visible) { // eve_lug ?>
	<tr<?php echo $evento->eve_lug->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_lug->FldCaption() ?></td>
		<td<?php echo $evento->eve_lug->CellAttributes() ?>>
<div<?php echo $evento->eve_lug->ViewAttributes() ?>><?php echo $evento->eve_lug->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_nom->Visible) { // eve_nom ?>
	<tr<?php echo $evento->eve_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_nom->FldCaption() ?></td>
		<td<?php echo $evento->eve_nom->CellAttributes() ?>>
<div<?php echo $evento->eve_nom->ViewAttributes() ?>><?php echo $evento->eve_nom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_des->Visible) { // eve_des ?>
	<tr<?php echo $evento->eve_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_des->FldCaption() ?></td>
		<td<?php echo $evento->eve_des->CellAttributes() ?>>
<div<?php echo $evento->eve_des->ViewAttributes() ?>><?php echo $evento->eve_des->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_obj->Visible) { // eve_obj ?>
	<tr<?php echo $evento->eve_obj->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_obj->FldCaption() ?></td>
		<td<?php echo $evento->eve_obj->CellAttributes() ?>>
<div<?php echo $evento->eve_obj->ViewAttributes() ?>><?php echo $evento->eve_obj->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_res->Visible) { // eve_res ?>
	<tr<?php echo $evento->eve_res->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_res->FldCaption() ?></td>
		<td<?php echo $evento->eve_res->CellAttributes() ?>>
<div<?php echo $evento->eve_res->ViewAttributes() ?>><?php echo $evento->eve_res->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_dur->Visible) { // eve_dur ?>
	<tr<?php echo $evento->eve_dur->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_dur->FldCaption() ?></td>
		<td<?php echo $evento->eve_dur->CellAttributes() ?>>
<div<?php echo $evento->eve_dur->ViewAttributes() ?>><?php echo $evento->eve_dur->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fei->Visible) { // eve_fei ?>
	<tr<?php echo $evento->eve_fei->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fei->FldCaption() ?></td>
		<td<?php echo $evento->eve_fei->CellAttributes() ?>>
<div<?php echo $evento->eve_fei->ViewAttributes() ?>><?php echo $evento->eve_fei->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fef->Visible) { // eve_fef ?>
	<tr<?php echo $evento->eve_fef->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fef->FldCaption() ?></td>
		<td<?php echo $evento->eve_fef->CellAttributes() ?>>
<div<?php echo $evento->eve_fef->ViewAttributes() ?>><?php echo $evento->eve_fef->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_dis->Visible) { // eve_dis ?>
	<tr<?php echo $evento->eve_dis->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_dis->FldCaption() ?></td>
		<td<?php echo $evento->eve_dis->CellAttributes() ?>>
<div<?php echo $evento->eve_dis->ViewAttributes() ?>><?php echo $evento->eve_dis->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_com->Visible) { // eve_com ?>
	<tr<?php echo $evento->eve_com->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_com->FldCaption() ?></td>
		<td<?php echo $evento->eve_com->CellAttributes() ?>>
<div<?php echo $evento->eve_com->ViewAttributes() ?>><?php echo $evento->eve_com->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_hom->Visible) { // eve_hom ?>
	<tr<?php echo $evento->eve_hom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_hom->FldCaption() ?></td>
		<td<?php echo $evento->eve_hom->CellAttributes() ?>>
<div<?php echo $evento->eve_hom->ViewAttributes() ?>><?php echo $evento->eve_hom->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_muj->Visible) { // eve_muj ?>
	<tr<?php echo $evento->eve_muj->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_muj->FldCaption() ?></td>
		<td<?php echo $evento->eve_muj->CellAttributes() ?>>
<div<?php echo $evento->eve_muj->ViewAttributes() ?>><?php echo $evento->eve_muj->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_for->Visible) { // eve_for ?>
	<tr<?php echo $evento->eve_for->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_for->FldCaption() ?></td>
		<td<?php echo $evento->eve_for->CellAttributes() ?>>
<div<?php echo $evento->eve_for->ViewAttributes() ?>><?php echo $evento->eve_for->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_dem->Visible) { // eve_dem ?>
	<tr<?php echo $evento->eve_dem->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_dem->FldCaption() ?></td>
		<td<?php echo $evento->eve_dem->CellAttributes() ?>>
<div<?php echo $evento->eve_dem->ViewAttributes() ?>><?php echo $evento->eve_dem->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_sta->Visible) { // eve_sta ?>
	<tr<?php echo $evento->eve_sta->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_sta->FldCaption() ?></td>
		<td<?php echo $evento->eve_sta->CellAttributes() ?>>
<div<?php echo $evento->eve_sta->ViewAttributes() ?>><?php echo $evento->eve_sta->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_lo1->Visible) { // eve_lo1 ?>
	<tr<?php echo $evento->eve_lo1->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_lo1->FldCaption() ?></td>
		<td<?php echo $evento->eve_lo1->CellAttributes() ?>>
<?php if ($evento->eve_lo1->HrefValue <> "" || $evento->eve_lo1->TooltipValue <> "") { ?>
<?php if (!empty($evento->eve_lo1->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_lo1->UploadPath, FALSE) . $evento->eve_lo1->Upload->DbValue) ?>&width=<?php echo $evento->eve_lo1->ImageWidth ?>&height=<?php echo $evento->eve_lo1->ImageHeight ?>" border=0<?php echo $evento->eve_lo1->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } else { ?>
<?php if (!empty($evento->eve_lo1->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_lo1->UploadPath, FALSE) . $evento->eve_lo1->Upload->DbValue) ?>&width=<?php echo $evento->eve_lo1->ImageWidth ?>&height=<?php echo $evento->eve_lo1->ImageHeight ?>" border=0<?php echo $evento->eve_lo1->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } ?>
</td>
	</tr>
<?php } ?>
<?php if ($evento->eve_tx1->Visible) { // eve_tx1 ?>
	<tr<?php echo $evento->eve_tx1->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_tx1->FldCaption() ?></td>
		<td<?php echo $evento->eve_tx1->CellAttributes() ?>>
<div<?php echo $evento->eve_tx1->ViewAttributes() ?>><?php echo $evento->eve_tx1->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_tit->Visible) { // eve_tit ?>
	<tr<?php echo $evento->eve_tit->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_tit->FldCaption() ?></td>
		<td<?php echo $evento->eve_tit->CellAttributes() ?>>
<div<?php echo $evento->eve_tit->ViewAttributes() ?>><?php echo $evento->eve_tit->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_tx2->Visible) { // eve_tx2 ?>
	<tr<?php echo $evento->eve_tx2->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_tx2->FldCaption() ?></td>
		<td<?php echo $evento->eve_tx2->CellAttributes() ?>>
<div<?php echo $evento->eve_tx2->ViewAttributes() ?>><?php echo $evento->eve_tx2->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_ftx->Visible) { // eve_ftx ?>
	<tr<?php echo $evento->eve_ftx->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_ftx->FldCaption() ?></td>
		<td<?php echo $evento->eve_ftx->CellAttributes() ?>>
<div<?php echo $evento->eve_ftx->ViewAttributes() ?>><?php echo $evento->eve_ftx->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi1_a->Visible) { // eve_fi1_a ?>
	<tr<?php echo $evento->eve_fi1_a->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi1_a->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi1_a->CellAttributes() ?>>
<div<?php echo $evento->eve_fi1_a->ViewAttributes() ?>><?php echo $evento->eve_fi1_a->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi1_b->Visible) { // eve_fi1_b ?>
	<tr<?php echo $evento->eve_fi1_b->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi1_b->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi1_b->CellAttributes() ?>>
<div<?php echo $evento->eve_fi1_b->ViewAttributes() ?>><?php echo $evento->eve_fi1_b->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi1_c->Visible) { // eve_fi1_c ?>
	<tr<?php echo $evento->eve_fi1_c->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi1_c->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi1_c->CellAttributes() ?>>
<div<?php echo $evento->eve_fi1_c->ViewAttributes() ?>><?php echo $evento->eve_fi1_c->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi2_a->Visible) { // eve_fi2_a ?>
	<tr<?php echo $evento->eve_fi2_a->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi2_a->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi2_a->CellAttributes() ?>>
<div<?php echo $evento->eve_fi2_a->ViewAttributes() ?>><?php echo $evento->eve_fi2_a->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi2_b->Visible) { // eve_fi2_b ?>
	<tr<?php echo $evento->eve_fi2_b->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi2_b->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi2_b->CellAttributes() ?>>
<div<?php echo $evento->eve_fi2_b->ViewAttributes() ?>><?php echo $evento->eve_fi2_b->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi2_c->Visible) { // eve_fi2_c ?>
	<tr<?php echo $evento->eve_fi2_c->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi2_c->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi2_c->CellAttributes() ?>>
<div<?php echo $evento->eve_fi2_c->ViewAttributes() ?>><?php echo $evento->eve_fi2_c->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi3_a->Visible) { // eve_fi3_a ?>
	<tr<?php echo $evento->eve_fi3_a->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi3_a->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi3_a->CellAttributes() ?>>
<div<?php echo $evento->eve_fi3_a->ViewAttributes() ?>><?php echo $evento->eve_fi3_a->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi3_b->Visible) { // eve_fi3_b ?>
	<tr<?php echo $evento->eve_fi3_b->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi3_b->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi3_b->CellAttributes() ?>>
<div<?php echo $evento->eve_fi3_b->ViewAttributes() ?>><?php echo $evento->eve_fi3_b->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi3_c->Visible) { // eve_fi3_c ?>
	<tr<?php echo $evento->eve_fi3_c->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi3_c->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi3_c->CellAttributes() ?>>
<div<?php echo $evento->eve_fi3_c->ViewAttributes() ?>><?php echo $evento->eve_fi3_c->ViewValue ?></div></td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi1->Visible) { // eve_fi1 ?>
	<tr<?php echo $evento->eve_fi1->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi1->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi1->CellAttributes() ?>>
<?php if ($evento->eve_fi1->HrefValue <> "" || $evento->eve_fi1->TooltipValue <> "") { ?>
<?php if (!empty($evento->eve_fi1->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi1->UploadPath, FALSE) . $evento->eve_fi1->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi1->ImageWidth ?>&height=<?php echo $evento->eve_fi1->ImageHeight ?>" border=0<?php echo $evento->eve_fi1->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } else { ?>
<?php if (!empty($evento->eve_fi1->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi1->UploadPath, FALSE) . $evento->eve_fi1->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi1->ImageWidth ?>&height=<?php echo $evento->eve_fi1->ImageHeight ?>" border=0<?php echo $evento->eve_fi1->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } ?>
</td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi2->Visible) { // eve_fi2 ?>
	<tr<?php echo $evento->eve_fi2->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi2->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi2->CellAttributes() ?>>
<?php if ($evento->eve_fi2->HrefValue <> "" || $evento->eve_fi2->TooltipValue <> "") { ?>
<?php if (!empty($evento->eve_fi2->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi2->UploadPath, FALSE) . $evento->eve_fi2->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi2->ImageWidth ?>&height=<?php echo $evento->eve_fi2->ImageHeight ?>" border=0<?php echo $evento->eve_fi2->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } else { ?>
<?php if (!empty($evento->eve_fi2->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi2->UploadPath, FALSE) . $evento->eve_fi2->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi2->ImageWidth ?>&height=<?php echo $evento->eve_fi2->ImageHeight ?>" border=0<?php echo $evento->eve_fi2->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } ?>
</td>
	</tr>
<?php } ?>
<?php if ($evento->eve_fi3->Visible) { // eve_fi3 ?>
	<tr<?php echo $evento->eve_fi3->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento->eve_fi3->FldCaption() ?></td>
		<td<?php echo $evento->eve_fi3->CellAttributes() ?>>
<?php if ($evento->eve_fi3->HrefValue <> "" || $evento->eve_fi3->TooltipValue <> "") { ?>
<?php if (!empty($evento->eve_fi3->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi3->UploadPath, FALSE) . $evento->eve_fi3->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi3->ImageWidth ?>&height=<?php echo $evento->eve_fi3->ImageHeight ?>" border=0<?php echo $evento->eve_fi3->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } else { ?>
<?php if (!empty($evento->eve_fi3->Upload->DbValue)) { ?>
<img src="ewbv7.php?fn=<?php echo urlencode(ew_IncludeTrailingDelimiter($evento->eve_fi3->UploadPath, FALSE) . $evento->eve_fi3->Upload->DbValue) ?>&width=<?php echo $evento->eve_fi3->ImageWidth ?>&height=<?php echo $evento->eve_fi3->ImageHeight ?>" border=0<?php echo $evento->eve_fi3->ViewAttributes() ?>>
<?php } elseif (!in_array($evento->CurrentAction, array("I", "edit", "gridedit"))) { ?>	
&nbsp;
<?php } ?>
<?php } ?>
</td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<?php if ($evento->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$evento_view->Page_Terminate();
?>
<?php

//
// Page class
//
class cevento_view {

	// Page ID
	var $PageID = 'view';

	// Table name
	var $TableName = 'evento';

	// Page object name
	var $PageObjName = 'evento_view';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $evento;
		if ($evento->UseTokenInUrl) $PageUrl .= "t=" . $evento->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		if (@$_SESSION[EW_SESSION_MESSAGE] <> "") { // Append
			$_SESSION[EW_SESSION_MESSAGE] .= "<br>" . $v;
		} else {
			$_SESSION[EW_SESSION_MESSAGE] = $v;
		}
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage);
		if ($sMessage <> "") { // Message in Session, display
			echo "<p><span class=\"ewMessage\">" . $sMessage . "</span></p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $evento;
		if ($evento->UseTokenInUrl) {
			if ($objForm)
				return ($evento->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($evento->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cevento_view() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (evento)
		$GLOBALS["evento"] = new cevento();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'view', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'evento', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $evento;

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}
	var $lDisplayRecs = 1;
	var $lStartRec;
	var $lStopRec;
	var $lTotalRecs = 0;
	var $lRecRange = 10;
	var $lRecCnt;
	var $arRecKey = array();

	//
	// Page main
	//
	function Page_Main() {
		global $Language, $evento;
		$sReturnUrl = "";
		$bMatchRecord = FALSE;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET["eve_cod"] <> "") {
				$evento->eve_cod->setQueryStringValue($_GET["eve_cod"]);
				$this->arRecKey["eve_cod"] = $evento->eve_cod->QueryStringValue;
			} else {
				$sReturnUrl = "eventolist.php"; // Return to list
			}

			// Get action
			$evento->CurrentAction = "I"; // Display form
			switch ($evento->CurrentAction) {
				case "I": // Get a record to display
					if (!$this->LoadRow()) { // Load record based on key
						$this->setMessage($Language->Phrase("NoRecord")); // Set no record message
						$sReturnUrl = "eventolist.php"; // No matching record, return to list
					}
			}
		} else {
			$sReturnUrl = "eventolist.php"; // Not page request, return to list
		}
		if ($sReturnUrl <> "")
			$this->Page_Terminate($sReturnUrl);

		// Render row
		$evento->RowType = EW_ROWTYPE_VIEW;
		$this->RenderRow();
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $evento;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$evento->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$evento->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $evento->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$evento->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$evento->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$evento->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $evento;
		$sFilter = $evento->KeyFilter();

		// Call Row Selecting event
		$evento->Row_Selecting($sFilter);

		// Load SQL based on filter
		$evento->CurrentFilter = $sFilter;
		$sSql = $evento->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$evento->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $evento;
		$evento->eve_cod->setDbValue($rs->fields('eve_cod'));
		$evento->eve_evt_cod->setDbValue($rs->fields('eve_evt_cod'));
		$evento->eve_dep_cod->setDbValue($rs->fields('eve_dep_cod'));
		$evento->eve_prv_cod->setDbValue($rs->fields('eve_prv_cod'));
		$evento->eve_mun_cod->setDbValue($rs->fields('eve_mun_cod'));
		$evento->eve_com_cod->setDbValue($rs->fields('eve_com_cod'));
		$evento->eve_lug->setDbValue($rs->fields('eve_lug'));
		$evento->eve_nom->setDbValue($rs->fields('eve_nom'));
		$evento->eve_des->setDbValue($rs->fields('eve_des'));
		$evento->eve_obj->setDbValue($rs->fields('eve_obj'));
		$evento->eve_res->setDbValue($rs->fields('eve_res'));
		$evento->eve_dur->setDbValue($rs->fields('eve_dur'));
		$evento->eve_fei->setDbValue($rs->fields('eve_fei'));
		$evento->eve_fef->setDbValue($rs->fields('eve_fef'));
		$evento->eve_dis->setDbValue($rs->fields('eve_dis'));
		$evento->eve_com->setDbValue($rs->fields('eve_com'));
		$evento->eve_hom->setDbValue($rs->fields('eve_hom'));
		$evento->eve_muj->setDbValue($rs->fields('eve_muj'));
		$evento->eve_for->setDbValue($rs->fields('eve_for'));
		$evento->eve_dem->setDbValue($rs->fields('eve_dem'));
		$evento->eve_sta->setDbValue($rs->fields('eve_sta'));
		$evento->eve_lo1->Upload->DbValue = $rs->fields('eve_lo1');
		$evento->eve_tx1->setDbValue($rs->fields('eve_tx1'));
		$evento->eve_tit->setDbValue($rs->fields('eve_tit'));
		$evento->eve_tx2->setDbValue($rs->fields('eve_tx2'));
		$evento->eve_ftx->setDbValue($rs->fields('eve_ftx'));
		$evento->eve_fi1_a->setDbValue($rs->fields('eve_fi1_a'));
		$evento->eve_fi1_b->setDbValue($rs->fields('eve_fi1_b'));
		$evento->eve_fi1_c->setDbValue($rs->fields('eve_fi1_c'));
		$evento->eve_fi2_a->setDbValue($rs->fields('eve_fi2_a'));
		$evento->eve_fi2_b->setDbValue($rs->fields('eve_fi2_b'));
		$evento->eve_fi2_c->setDbValue($rs->fields('eve_fi2_c'));
		$evento->eve_fi3_a->setDbValue($rs->fields('eve_fi3_a'));
		$evento->eve_fi3_b->setDbValue($rs->fields('eve_fi3_b'));
		$evento->eve_fi3_c->setDbValue($rs->fields('eve_fi3_c'));
		$evento->eve_fi1->Upload->DbValue = $rs->fields('eve_fi1');
		$evento->eve_fi2->Upload->DbValue = $rs->fields('eve_fi2');
		$evento->eve_fi3->Upload->DbValue = $rs->fields('eve_fi3');
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $evento;

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print&" . "eve_cod=" . urlencode($evento->eve_cod->CurrentValue);
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html&" . "eve_cod=" . urlencode($evento->eve_cod->CurrentValue);
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel&" . "eve_cod=" . urlencode($evento->eve_cod->CurrentValue);
		$this->ExportWordUrl = $this->PageUrl() . "export=word&" . "eve_cod=" . urlencode($evento->eve_cod->CurrentValue);
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml&" . "eve_cod=" . urlencode($evento->eve_cod->CurrentValue);
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv&" . "eve_cod=" . urlencode($evento->eve_cod->CurrentValue);
		$this->AddUrl = $evento->AddUrl();
		$this->EditUrl = $evento->EditUrl();
		$this->CopyUrl = $evento->CopyUrl();
		$this->DeleteUrl = $evento->DeleteUrl();
		$this->ListUrl = $evento->ListUrl();

		// Call Row_Rendering event
		$evento->Row_Rendering();

		// Common render codes for all row types
		// eve_dep_cod

		$evento->eve_dep_cod->CellCssStyle = ""; $evento->eve_dep_cod->CellCssClass = "";
		$evento->eve_dep_cod->CellAttrs = array(); $evento->eve_dep_cod->ViewAttrs = array(); $evento->eve_dep_cod->EditAttrs = array();

		// eve_prv_cod
		$evento->eve_prv_cod->CellCssStyle = ""; $evento->eve_prv_cod->CellCssClass = "";
		$evento->eve_prv_cod->CellAttrs = array(); $evento->eve_prv_cod->ViewAttrs = array(); $evento->eve_prv_cod->EditAttrs = array();

		// eve_mun_cod
		$evento->eve_mun_cod->CellCssStyle = ""; $evento->eve_mun_cod->CellCssClass = "";
		$evento->eve_mun_cod->CellAttrs = array(); $evento->eve_mun_cod->ViewAttrs = array(); $evento->eve_mun_cod->EditAttrs = array();

		// eve_com_cod
		$evento->eve_com_cod->CellCssStyle = ""; $evento->eve_com_cod->CellCssClass = "";
		$evento->eve_com_cod->CellAttrs = array(); $evento->eve_com_cod->ViewAttrs = array(); $evento->eve_com_cod->EditAttrs = array();

		// eve_lug
		$evento->eve_lug->CellCssStyle = ""; $evento->eve_lug->CellCssClass = "";
		$evento->eve_lug->CellAttrs = array(); $evento->eve_lug->ViewAttrs = array(); $evento->eve_lug->EditAttrs = array();

		// eve_nom
		$evento->eve_nom->CellCssStyle = ""; $evento->eve_nom->CellCssClass = "";
		$evento->eve_nom->CellAttrs = array(); $evento->eve_nom->ViewAttrs = array(); $evento->eve_nom->EditAttrs = array();

		// eve_des
		$evento->eve_des->CellCssStyle = ""; $evento->eve_des->CellCssClass = "";
		$evento->eve_des->CellAttrs = array(); $evento->eve_des->ViewAttrs = array(); $evento->eve_des->EditAttrs = array();

		// eve_obj
		$evento->eve_obj->CellCssStyle = ""; $evento->eve_obj->CellCssClass = "";
		$evento->eve_obj->CellAttrs = array(); $evento->eve_obj->ViewAttrs = array(); $evento->eve_obj->EditAttrs = array();

		// eve_res
		$evento->eve_res->CellCssStyle = ""; $evento->eve_res->CellCssClass = "";
		$evento->eve_res->CellAttrs = array(); $evento->eve_res->ViewAttrs = array(); $evento->eve_res->EditAttrs = array();

		// eve_dur
		$evento->eve_dur->CellCssStyle = ""; $evento->eve_dur->CellCssClass = "";
		$evento->eve_dur->CellAttrs = array(); $evento->eve_dur->ViewAttrs = array(); $evento->eve_dur->EditAttrs = array();

		// eve_fei
		$evento->eve_fei->CellCssStyle = ""; $evento->eve_fei->CellCssClass = "";
		$evento->eve_fei->CellAttrs = array(); $evento->eve_fei->ViewAttrs = array(); $evento->eve_fei->EditAttrs = array();

		// eve_fef
		$evento->eve_fef->CellCssStyle = ""; $evento->eve_fef->CellCssClass = "";
		$evento->eve_fef->CellAttrs = array(); $evento->eve_fef->ViewAttrs = array(); $evento->eve_fef->EditAttrs = array();

		// eve_dis
		$evento->eve_dis->CellCssStyle = ""; $evento->eve_dis->CellCssClass = "";
		$evento->eve_dis->CellAttrs = array(); $evento->eve_dis->ViewAttrs = array(); $evento->eve_dis->EditAttrs = array();

		// eve_com
		$evento->eve_com->CellCssStyle = ""; $evento->eve_com->CellCssClass = "";
		$evento->eve_com->CellAttrs = array(); $evento->eve_com->ViewAttrs = array(); $evento->eve_com->EditAttrs = array();

		// eve_hom
		$evento->eve_hom->CellCssStyle = ""; $evento->eve_hom->CellCssClass = "";
		$evento->eve_hom->CellAttrs = array(); $evento->eve_hom->ViewAttrs = array(); $evento->eve_hom->EditAttrs = array();

		// eve_muj
		$evento->eve_muj->CellCssStyle = ""; $evento->eve_muj->CellCssClass = "";
		$evento->eve_muj->CellAttrs = array(); $evento->eve_muj->ViewAttrs = array(); $evento->eve_muj->EditAttrs = array();

		// eve_for
		$evento->eve_for->CellCssStyle = ""; $evento->eve_for->CellCssClass = "";
		$evento->eve_for->CellAttrs = array(); $evento->eve_for->ViewAttrs = array(); $evento->eve_for->EditAttrs = array();

		// eve_dem
		$evento->eve_dem->CellCssStyle = ""; $evento->eve_dem->CellCssClass = "";
		$evento->eve_dem->CellAttrs = array(); $evento->eve_dem->ViewAttrs = array(); $evento->eve_dem->EditAttrs = array();

		// eve_sta
		$evento->eve_sta->CellCssStyle = ""; $evento->eve_sta->CellCssClass = "";
		$evento->eve_sta->CellAttrs = array(); $evento->eve_sta->ViewAttrs = array(); $evento->eve_sta->EditAttrs = array();

		// eve_lo1
		$evento->eve_lo1->CellCssStyle = ""; $evento->eve_lo1->CellCssClass = "";
		$evento->eve_lo1->CellAttrs = array(); $evento->eve_lo1->ViewAttrs = array(); $evento->eve_lo1->EditAttrs = array();

		// eve_tx1
		$evento->eve_tx1->CellCssStyle = ""; $evento->eve_tx1->CellCssClass = "";
		$evento->eve_tx1->CellAttrs = array(); $evento->eve_tx1->ViewAttrs = array(); $evento->eve_tx1->EditAttrs = array();

		// eve_tit
		$evento->eve_tit->CellCssStyle = ""; $evento->eve_tit->CellCssClass = "";
		$evento->eve_tit->CellAttrs = array(); $evento->eve_tit->ViewAttrs = array(); $evento->eve_tit->EditAttrs = array();

		// eve_tx2
		$evento->eve_tx2->CellCssStyle = ""; $evento->eve_tx2->CellCssClass = "";
		$evento->eve_tx2->CellAttrs = array(); $evento->eve_tx2->ViewAttrs = array(); $evento->eve_tx2->EditAttrs = array();

		// eve_ftx
		$evento->eve_ftx->CellCssStyle = ""; $evento->eve_ftx->CellCssClass = "";
		$evento->eve_ftx->CellAttrs = array(); $evento->eve_ftx->ViewAttrs = array(); $evento->eve_ftx->EditAttrs = array();

		// eve_fi1_a
		$evento->eve_fi1_a->CellCssStyle = ""; $evento->eve_fi1_a->CellCssClass = "";
		$evento->eve_fi1_a->CellAttrs = array(); $evento->eve_fi1_a->ViewAttrs = array(); $evento->eve_fi1_a->EditAttrs = array();

		// eve_fi1_b
		$evento->eve_fi1_b->CellCssStyle = ""; $evento->eve_fi1_b->CellCssClass = "";
		$evento->eve_fi1_b->CellAttrs = array(); $evento->eve_fi1_b->ViewAttrs = array(); $evento->eve_fi1_b->EditAttrs = array();

		// eve_fi1_c
		$evento->eve_fi1_c->CellCssStyle = ""; $evento->eve_fi1_c->CellCssClass = "";
		$evento->eve_fi1_c->CellAttrs = array(); $evento->eve_fi1_c->ViewAttrs = array(); $evento->eve_fi1_c->EditAttrs = array();

		// eve_fi2_a
		$evento->eve_fi2_a->CellCssStyle = ""; $evento->eve_fi2_a->CellCssClass = "";
		$evento->eve_fi2_a->CellAttrs = array(); $evento->eve_fi2_a->ViewAttrs = array(); $evento->eve_fi2_a->EditAttrs = array();

		// eve_fi2_b
		$evento->eve_fi2_b->CellCssStyle = ""; $evento->eve_fi2_b->CellCssClass = "";
		$evento->eve_fi2_b->CellAttrs = array(); $evento->eve_fi2_b->ViewAttrs = array(); $evento->eve_fi2_b->EditAttrs = array();

		// eve_fi2_c
		$evento->eve_fi2_c->CellCssStyle = ""; $evento->eve_fi2_c->CellCssClass = "";
		$evento->eve_fi2_c->CellAttrs = array(); $evento->eve_fi2_c->ViewAttrs = array(); $evento->eve_fi2_c->EditAttrs = array();

		// eve_fi3_a
		$evento->eve_fi3_a->CellCssStyle = ""; $evento->eve_fi3_a->CellCssClass = "";
		$evento->eve_fi3_a->CellAttrs = array(); $evento->eve_fi3_a->ViewAttrs = array(); $evento->eve_fi3_a->EditAttrs = array();

		// eve_fi3_b
		$evento->eve_fi3_b->CellCssStyle = ""; $evento->eve_fi3_b->CellCssClass = "";
		$evento->eve_fi3_b->CellAttrs = array(); $evento->eve_fi3_b->ViewAttrs = array(); $evento->eve_fi3_b->EditAttrs = array();

		// eve_fi3_c
		$evento->eve_fi3_c->CellCssStyle = ""; $evento->eve_fi3_c->CellCssClass = "";
		$evento->eve_fi3_c->CellAttrs = array(); $evento->eve_fi3_c->ViewAttrs = array(); $evento->eve_fi3_c->EditAttrs = array();

		// eve_fi1
		$evento->eve_fi1->CellCssStyle = ""; $evento->eve_fi1->CellCssClass = "";
		$evento->eve_fi1->CellAttrs = array(); $evento->eve_fi1->ViewAttrs = array(); $evento->eve_fi1->EditAttrs = array();

		// eve_fi2
		$evento->eve_fi2->CellCssStyle = ""; $evento->eve_fi2->CellCssClass = "";
		$evento->eve_fi2->CellAttrs = array(); $evento->eve_fi2->ViewAttrs = array(); $evento->eve_fi2->EditAttrs = array();

		// eve_fi3
		$evento->eve_fi3->CellCssStyle = ""; $evento->eve_fi3->CellCssClass = "";
		$evento->eve_fi3->CellAttrs = array(); $evento->eve_fi3->ViewAttrs = array(); $evento->eve_fi3->EditAttrs = array();
		if ($evento->RowType == EW_ROWTYPE_VIEW) { // View row

			// eve_dep_cod
			if (strval($evento->eve_dep_cod->CurrentValue) <> "") {
				$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($evento->eve_dep_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$evento->eve_dep_cod->ViewValue = $rswrk->fields('dep_nom');
					$rswrk->Close();
				} else {
					$evento->eve_dep_cod->ViewValue = $evento->eve_dep_cod->CurrentValue;
				}
			} else {
				$evento->eve_dep_cod->ViewValue = NULL;
			}
			$evento->eve_dep_cod->CssStyle = "";
			$evento->eve_dep_cod->CssClass = "";
			$evento->eve_dep_cod->ViewCustomAttributes = "";

			// eve_prv_cod
			if (strval($evento->eve_prv_cod->CurrentValue) <> "") {
				$sFilterWrk = "`prv_cod` = '" . ew_AdjustSql($evento->eve_prv_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `prv_nom` FROM `provincia`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$evento->eve_prv_cod->ViewValue = $rswrk->fields('prv_nom');
					$rswrk->Close();
				} else {
					$evento->eve_prv_cod->ViewValue = $evento->eve_prv_cod->CurrentValue;
				}
			} else {
				$evento->eve_prv_cod->ViewValue = NULL;
			}
			$evento->eve_prv_cod->CssStyle = "";
			$evento->eve_prv_cod->CssClass = "";
			$evento->eve_prv_cod->ViewCustomAttributes = "";

			// eve_mun_cod
			if (strval($evento->eve_mun_cod->CurrentValue) <> "") {
				$sFilterWrk = "`mun_cod` = '" . ew_AdjustSql($evento->eve_mun_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `mun_nom` FROM `municipio`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$evento->eve_mun_cod->ViewValue = $rswrk->fields('mun_nom');
					$rswrk->Close();
				} else {
					$evento->eve_mun_cod->ViewValue = $evento->eve_mun_cod->CurrentValue;
				}
			} else {
				$evento->eve_mun_cod->ViewValue = NULL;
			}
			$evento->eve_mun_cod->CssStyle = "";
			$evento->eve_mun_cod->CssClass = "";
			$evento->eve_mun_cod->ViewCustomAttributes = "";

			// eve_com_cod
			if (strval($evento->eve_com_cod->CurrentValue) <> "") {
				$sFilterWrk = "`com_cod` = '" . ew_AdjustSql($evento->eve_com_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `com_nom` FROM `comunidad`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$evento->eve_com_cod->ViewValue = $rswrk->fields('com_nom');
					$rswrk->Close();
				} else {
					$evento->eve_com_cod->ViewValue = $evento->eve_com_cod->CurrentValue;
				}
			} else {
				$evento->eve_com_cod->ViewValue = NULL;
			}
			$evento->eve_com_cod->CssStyle = "";
			$evento->eve_com_cod->CssClass = "";
			$evento->eve_com_cod->ViewCustomAttributes = "";

			// eve_lug
			$evento->eve_lug->ViewValue = $evento->eve_lug->CurrentValue;
			$evento->eve_lug->CssStyle = "";
			$evento->eve_lug->CssClass = "";
			$evento->eve_lug->ViewCustomAttributes = "";

			// eve_nom
			$evento->eve_nom->ViewValue = $evento->eve_nom->CurrentValue;
			$evento->eve_nom->CssStyle = "";
			$evento->eve_nom->CssClass = "";
			$evento->eve_nom->ViewCustomAttributes = "";

			// eve_des
			$evento->eve_des->ViewValue = $evento->eve_des->CurrentValue;
			$evento->eve_des->CssStyle = "";
			$evento->eve_des->CssClass = "";
			$evento->eve_des->ViewCustomAttributes = "";

			// eve_obj
			$evento->eve_obj->ViewValue = $evento->eve_obj->CurrentValue;
			$evento->eve_obj->CssStyle = "";
			$evento->eve_obj->CssClass = "";
			$evento->eve_obj->ViewCustomAttributes = "";

			// eve_res
			$evento->eve_res->ViewValue = $evento->eve_res->CurrentValue;
			$evento->eve_res->CssStyle = "";
			$evento->eve_res->CssClass = "";
			$evento->eve_res->ViewCustomAttributes = "";

			// eve_dur
			$evento->eve_dur->ViewValue = $evento->eve_dur->CurrentValue;
			$evento->eve_dur->CssStyle = "";
			$evento->eve_dur->CssClass = "";
			$evento->eve_dur->ViewCustomAttributes = "";

			// eve_fei
			$evento->eve_fei->ViewValue = $evento->eve_fei->CurrentValue;
			$evento->eve_fei->ViewValue = ew_FormatDateTime($evento->eve_fei->ViewValue, 7);
			$evento->eve_fei->CssStyle = "";
			$evento->eve_fei->CssClass = "";
			$evento->eve_fei->ViewCustomAttributes = "";

			// eve_fef
			$evento->eve_fef->ViewValue = $evento->eve_fef->CurrentValue;
			$evento->eve_fef->ViewValue = ew_FormatDateTime($evento->eve_fef->ViewValue, 7);
			$evento->eve_fef->CssStyle = "";
			$evento->eve_fef->CssClass = "";
			$evento->eve_fef->ViewCustomAttributes = "";

			// eve_dis
			$evento->eve_dis->ViewValue = $evento->eve_dis->CurrentValue;
			$evento->eve_dis->CssStyle = "";
			$evento->eve_dis->CssClass = "";
			$evento->eve_dis->ViewCustomAttributes = "";

			// eve_com
			$evento->eve_com->ViewValue = $evento->eve_com->CurrentValue;
			$evento->eve_com->CssStyle = "";
			$evento->eve_com->CssClass = "";
			$evento->eve_com->ViewCustomAttributes = "";

			// eve_hom
			$evento->eve_hom->ViewValue = $evento->eve_hom->CurrentValue;
			$evento->eve_hom->CssStyle = "";
			$evento->eve_hom->CssClass = "";
			$evento->eve_hom->ViewCustomAttributes = "";

			// eve_muj
			$evento->eve_muj->ViewValue = $evento->eve_muj->CurrentValue;
			$evento->eve_muj->CssStyle = "";
			$evento->eve_muj->CssClass = "";
			$evento->eve_muj->ViewCustomAttributes = "";

			// eve_for
			$evento->eve_for->ViewValue = $evento->eve_for->CurrentValue;
			$evento->eve_for->CssStyle = "";
			$evento->eve_for->CssClass = "";
			$evento->eve_for->ViewCustomAttributes = "";

			// eve_dem
			$evento->eve_dem->ViewValue = $evento->eve_dem->CurrentValue;
			$evento->eve_dem->CssStyle = "";
			$evento->eve_dem->CssClass = "";
			$evento->eve_dem->ViewCustomAttributes = "";

			// eve_sta
			if (strval($evento->eve_sta->CurrentValue) <> "") {
				switch ($evento->eve_sta->CurrentValue) {
					case "0":
						$evento->eve_sta->ViewValue = "Vigente";
						break;
					case "1":
						$evento->eve_sta->ViewValue = "Receso";
						break;
					case "2":
						$evento->eve_sta->ViewValue = "Cancelado";
						break;
					case "3":
						$evento->eve_sta->ViewValue = "Completado";
						break;
					default:
						$evento->eve_sta->ViewValue = $evento->eve_sta->CurrentValue;
				}
			} else {
				$evento->eve_sta->ViewValue = NULL;
			}
			$evento->eve_sta->CssStyle = "";
			$evento->eve_sta->CssClass = "";
			$evento->eve_sta->ViewCustomAttributes = "";

			// eve_lo1
			if (!ew_Empty($evento->eve_lo1->Upload->DbValue)) {
				$evento->eve_lo1->ViewValue = $evento->eve_lo1->Upload->DbValue;
				$evento->eve_lo1->ImageWidth = 120;
				$evento->eve_lo1->ImageHeight = 0;
				$evento->eve_lo1->ImageAlt = $evento->eve_lo1->FldAlt();
			} else {
				$evento->eve_lo1->ViewValue = "";
			}
			$evento->eve_lo1->CssStyle = "";
			$evento->eve_lo1->CssClass = "";
			$evento->eve_lo1->ViewCustomAttributes = "";

			// eve_tx1
			$evento->eve_tx1->ViewValue = $evento->eve_tx1->CurrentValue;
			$evento->eve_tx1->CssStyle = "";
			$evento->eve_tx1->CssClass = "";
			$evento->eve_tx1->ViewCustomAttributes = "";

			// eve_tit
			$evento->eve_tit->ViewValue = $evento->eve_tit->CurrentValue;
			$evento->eve_tit->CssStyle = "";
			$evento->eve_tit->CssClass = "";
			$evento->eve_tit->ViewCustomAttributes = "";

			// eve_tx2
			$evento->eve_tx2->ViewValue = $evento->eve_tx2->CurrentValue;
			$evento->eve_tx2->CssStyle = "";
			$evento->eve_tx2->CssClass = "";
			$evento->eve_tx2->ViewCustomAttributes = "";

			// eve_ftx
			$evento->eve_ftx->ViewValue = $evento->eve_ftx->CurrentValue;
			$evento->eve_ftx->CssStyle = "";
			$evento->eve_ftx->CssClass = "";
			$evento->eve_ftx->ViewCustomAttributes = "";

			// eve_fi1_a
			$evento->eve_fi1_a->ViewValue = $evento->eve_fi1_a->CurrentValue;
			$evento->eve_fi1_a->CssStyle = "";
			$evento->eve_fi1_a->CssClass = "";
			$evento->eve_fi1_a->ViewCustomAttributes = "";

			// eve_fi1_b
			$evento->eve_fi1_b->ViewValue = $evento->eve_fi1_b->CurrentValue;
			$evento->eve_fi1_b->CssStyle = "";
			$evento->eve_fi1_b->CssClass = "";
			$evento->eve_fi1_b->ViewCustomAttributes = "";

			// eve_fi1_c
			$evento->eve_fi1_c->ViewValue = $evento->eve_fi1_c->CurrentValue;
			$evento->eve_fi1_c->CssStyle = "";
			$evento->eve_fi1_c->CssClass = "";
			$evento->eve_fi1_c->ViewCustomAttributes = "";

			// eve_fi2_a
			$evento->eve_fi2_a->ViewValue = $evento->eve_fi2_a->CurrentValue;
			$evento->eve_fi2_a->CssStyle = "";
			$evento->eve_fi2_a->CssClass = "";
			$evento->eve_fi2_a->ViewCustomAttributes = "";

			// eve_fi2_b
			$evento->eve_fi2_b->ViewValue = $evento->eve_fi2_b->CurrentValue;
			$evento->eve_fi2_b->CssStyle = "";
			$evento->eve_fi2_b->CssClass = "";
			$evento->eve_fi2_b->ViewCustomAttributes = "";

			// eve_fi2_c
			$evento->eve_fi2_c->ViewValue = $evento->eve_fi2_c->CurrentValue;
			$evento->eve_fi2_c->CssStyle = "";
			$evento->eve_fi2_c->CssClass = "";
			$evento->eve_fi2_c->ViewCustomAttributes = "";

			// eve_fi3_a
			$evento->eve_fi3_a->ViewValue = $evento->eve_fi3_a->CurrentValue;
			$evento->eve_fi3_a->CssStyle = "";
			$evento->eve_fi3_a->CssClass = "";
			$evento->eve_fi3_a->ViewCustomAttributes = "";

			// eve_fi3_b
			$evento->eve_fi3_b->ViewValue = $evento->eve_fi3_b->CurrentValue;
			$evento->eve_fi3_b->CssStyle = "";
			$evento->eve_fi3_b->CssClass = "";
			$evento->eve_fi3_b->ViewCustomAttributes = "";

			// eve_fi3_c
			$evento->eve_fi3_c->ViewValue = $evento->eve_fi3_c->CurrentValue;
			$evento->eve_fi3_c->CssStyle = "";
			$evento->eve_fi3_c->CssClass = "";
			$evento->eve_fi3_c->ViewCustomAttributes = "";

			// eve_fi1
			if (!ew_Empty($evento->eve_fi1->Upload->DbValue)) {
				$evento->eve_fi1->ViewValue = $evento->eve_fi1->Upload->DbValue;
				$evento->eve_fi1->ImageWidth = 120;
				$evento->eve_fi1->ImageHeight = 0;
				$evento->eve_fi1->ImageAlt = $evento->eve_fi1->FldAlt();
			} else {
				$evento->eve_fi1->ViewValue = "";
			}
			$evento->eve_fi1->CssStyle = "";
			$evento->eve_fi1->CssClass = "";
			$evento->eve_fi1->ViewCustomAttributes = "";

			// eve_fi2
			if (!ew_Empty($evento->eve_fi2->Upload->DbValue)) {
				$evento->eve_fi2->ViewValue = $evento->eve_fi2->Upload->DbValue;
				$evento->eve_fi2->ImageWidth = 120;
				$evento->eve_fi2->ImageHeight = 0;
				$evento->eve_fi2->ImageAlt = $evento->eve_fi2->FldAlt();
			} else {
				$evento->eve_fi2->ViewValue = "";
			}
			$evento->eve_fi2->CssStyle = "";
			$evento->eve_fi2->CssClass = "";
			$evento->eve_fi2->ViewCustomAttributes = "";

			// eve_fi3
			if (!ew_Empty($evento->eve_fi3->Upload->DbValue)) {
				$evento->eve_fi3->ViewValue = $evento->eve_fi3->Upload->DbValue;
				$evento->eve_fi3->ImageWidth = 120;
				$evento->eve_fi3->ImageHeight = 0;
				$evento->eve_fi3->ImageAlt = $evento->eve_fi3->FldAlt();
			} else {
				$evento->eve_fi3->ViewValue = "";
			}
			$evento->eve_fi3->CssStyle = "";
			$evento->eve_fi3->CssClass = "";
			$evento->eve_fi3->ViewCustomAttributes = "";

			// eve_dep_cod
			$evento->eve_dep_cod->HrefValue = "";
			$evento->eve_dep_cod->TooltipValue = "";

			// eve_prv_cod
			$evento->eve_prv_cod->HrefValue = "";
			$evento->eve_prv_cod->TooltipValue = "";

			// eve_mun_cod
			$evento->eve_mun_cod->HrefValue = "";
			$evento->eve_mun_cod->TooltipValue = "";

			// eve_com_cod
			$evento->eve_com_cod->HrefValue = "";
			$evento->eve_com_cod->TooltipValue = "";

			// eve_lug
			$evento->eve_lug->HrefValue = "";
			$evento->eve_lug->TooltipValue = "";

			// eve_nom
			$evento->eve_nom->HrefValue = "";
			$evento->eve_nom->TooltipValue = "";

			// eve_des
			$evento->eve_des->HrefValue = "";
			$evento->eve_des->TooltipValue = "";

			// eve_obj
			$evento->eve_obj->HrefValue = "";
			$evento->eve_obj->TooltipValue = "";

			// eve_res
			$evento->eve_res->HrefValue = "";
			$evento->eve_res->TooltipValue = "";

			// eve_dur
			$evento->eve_dur->HrefValue = "";
			$evento->eve_dur->TooltipValue = "";

			// eve_fei
			$evento->eve_fei->HrefValue = "";
			$evento->eve_fei->TooltipValue = "";

			// eve_fef
			$evento->eve_fef->HrefValue = "";
			$evento->eve_fef->TooltipValue = "";

			// eve_dis
			$evento->eve_dis->HrefValue = "";
			$evento->eve_dis->TooltipValue = "";

			// eve_com
			$evento->eve_com->HrefValue = "";
			$evento->eve_com->TooltipValue = "";

			// eve_hom
			$evento->eve_hom->HrefValue = "";
			$evento->eve_hom->TooltipValue = "";

			// eve_muj
			$evento->eve_muj->HrefValue = "";
			$evento->eve_muj->TooltipValue = "";

			// eve_for
			$evento->eve_for->HrefValue = "";
			$evento->eve_for->TooltipValue = "";

			// eve_dem
			$evento->eve_dem->HrefValue = "";
			$evento->eve_dem->TooltipValue = "";

			// eve_sta
			$evento->eve_sta->HrefValue = "";
			$evento->eve_sta->TooltipValue = "";

			// eve_lo1
			$evento->eve_lo1->HrefValue = "";
			$evento->eve_lo1->TooltipValue = "";

			// eve_tx1
			$evento->eve_tx1->HrefValue = "";
			$evento->eve_tx1->TooltipValue = "";

			// eve_tit
			$evento->eve_tit->HrefValue = "";
			$evento->eve_tit->TooltipValue = "";

			// eve_tx2
			$evento->eve_tx2->HrefValue = "";
			$evento->eve_tx2->TooltipValue = "";

			// eve_ftx
			$evento->eve_ftx->HrefValue = "";
			$evento->eve_ftx->TooltipValue = "";

			// eve_fi1_a
			$evento->eve_fi1_a->HrefValue = "";
			$evento->eve_fi1_a->TooltipValue = "";

			// eve_fi1_b
			$evento->eve_fi1_b->HrefValue = "";
			$evento->eve_fi1_b->TooltipValue = "";

			// eve_fi1_c
			$evento->eve_fi1_c->HrefValue = "";
			$evento->eve_fi1_c->TooltipValue = "";

			// eve_fi2_a
			$evento->eve_fi2_a->HrefValue = "";
			$evento->eve_fi2_a->TooltipValue = "";

			// eve_fi2_b
			$evento->eve_fi2_b->HrefValue = "";
			$evento->eve_fi2_b->TooltipValue = "";

			// eve_fi2_c
			$evento->eve_fi2_c->HrefValue = "";
			$evento->eve_fi2_c->TooltipValue = "";

			// eve_fi3_a
			$evento->eve_fi3_a->HrefValue = "";
			$evento->eve_fi3_a->TooltipValue = "";

			// eve_fi3_b
			$evento->eve_fi3_b->HrefValue = "";
			$evento->eve_fi3_b->TooltipValue = "";

			// eve_fi3_c
			$evento->eve_fi3_c->HrefValue = "";
			$evento->eve_fi3_c->TooltipValue = "";

			// eve_fi1
			$evento->eve_fi1->HrefValue = "";
			$evento->eve_fi1->TooltipValue = "";

			// eve_fi2
			$evento->eve_fi2->HrefValue = "";
			$evento->eve_fi2->TooltipValue = "";

			// eve_fi3
			$evento->eve_fi3->HrefValue = "";
			$evento->eve_fi3->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($evento->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$evento->Row_Rendered();
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	function Message_Showing(&$msg) {

		// Example:
		//$msg = "your new message";

	}
}
?>
