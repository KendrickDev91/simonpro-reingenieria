<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "indicador_globalinfo.php" ?>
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
$indicador_global_list = new cindicador_global_list();
$Page =& $indicador_global_list;

// Page init
$indicador_global_list->Page_Init();

// Page main
$indicador_global_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($indicador_global->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var indicador_global_list = new ew_Page("indicador_global_list");

// page properties
indicador_global_list.PageID = "list"; // page ID
indicador_global_list.FormID = "findicador_globallist"; // form ID
var EW_PAGE_ID = indicador_global_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
indicador_global_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
indicador_global_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
indicador_global_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($indicador_global->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$indicador_global_list->lTotalRecs = $indicador_global->SelectRecordCount();
	} else {
		if ($rs = $indicador_global_list->LoadRecordset())
			$indicador_global_list->lTotalRecs = $rs->RecordCount();
	}
	$indicador_global_list->lStartRec = 1;
	if ($indicador_global_list->lDisplayRecs <= 0 || ($indicador_global->Export <> "" && $indicador_global->ExportAll)) // Display all records
		$indicador_global_list->lDisplayRecs = $indicador_global_list->lTotalRecs;
	if (!($indicador_global->Export <> "" && $indicador_global->ExportAll))
		$indicador_global_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $indicador_global_list->LoadRecordset($indicador_global_list->lStartRec-1, $indicador_global_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $indicador_global->TableCaption() ?>
<?php if ($indicador_global->Export == "" && $indicador_global->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $indicador_global_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $indicador_global_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $indicador_global_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $indicador_global_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($indicador_global->Export == "" && $indicador_global->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(indicador_global_list);" style="text-decoration: none;"><img id="indicador_global_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="indicador_global_list_SearchPanel">
<form name="findicador_globallistsrch" id="findicador_globallistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="indicador_global">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($indicador_global->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $indicador_global_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($indicador_global->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($indicador_global->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($indicador_global->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$indicador_global_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="findicador_globallist" id="findicador_globallist" class="ewForm" action="" method="post">
<div id="gmp_indicador_global" class="ewGridMiddlePanel">
<?php if ($indicador_global_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $indicador_global->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$indicador_global_list->RenderListOptions();

// Render list options (header, left)
$indicador_global_list->ListOptions->Render("header", "left");
?>
<?php if ($indicador_global->igl_cod->Visible) { // igl_cod ?>
	<?php if ($indicador_global->SortUrl($indicador_global->igl_cod) == "") { ?>
		<td><?php echo $indicador_global->igl_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $indicador_global->SortUrl($indicador_global->igl_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $indicador_global->igl_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($indicador_global->igl_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($indicador_global->igl_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($indicador_global->igl_uni_cod->Visible) { // igl_uni_cod ?>
	<?php if ($indicador_global->SortUrl($indicador_global->igl_uni_cod) == "") { ?>
		<td><?php echo $indicador_global->igl_uni_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $indicador_global->SortUrl($indicador_global->igl_uni_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $indicador_global->igl_uni_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($indicador_global->igl_uni_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($indicador_global->igl_uni_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($indicador_global->igl_nom->Visible) { // igl_nom ?>
	<?php if ($indicador_global->SortUrl($indicador_global->igl_nom) == "") { ?>
		<td><?php echo $indicador_global->igl_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $indicador_global->SortUrl($indicador_global->igl_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $indicador_global->igl_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($indicador_global->igl_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($indicador_global->igl_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($indicador_global->igl_des->Visible) { // igl_des ?>
	<?php if ($indicador_global->SortUrl($indicador_global->igl_des) == "") { ?>
		<td><?php echo $indicador_global->igl_des->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $indicador_global->SortUrl($indicador_global->igl_des) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $indicador_global->igl_des->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($indicador_global->igl_des->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($indicador_global->igl_des->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($indicador_global->igl_def->Visible) { // igl_def ?>
	<?php if ($indicador_global->SortUrl($indicador_global->igl_def) == "") { ?>
		<td><?php echo $indicador_global->igl_def->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $indicador_global->SortUrl($indicador_global->igl_def) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $indicador_global->igl_def->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($indicador_global->igl_def->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($indicador_global->igl_def->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($indicador_global->igl_mca->Visible) { // igl_mca ?>
	<?php if ($indicador_global->SortUrl($indicador_global->igl_mca) == "") { ?>
		<td><?php echo $indicador_global->igl_mca->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $indicador_global->SortUrl($indicador_global->igl_mca) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $indicador_global->igl_mca->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($indicador_global->igl_mca->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($indicador_global->igl_mca->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($indicador_global->igl_mve->Visible) { // igl_mve ?>
	<?php if ($indicador_global->SortUrl($indicador_global->igl_mve) == "") { ?>
		<td><?php echo $indicador_global->igl_mve->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $indicador_global->SortUrl($indicador_global->igl_mve) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $indicador_global->igl_mve->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($indicador_global->igl_mve->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($indicador_global->igl_mve->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($indicador_global->igl_fue->Visible) { // igl_fue ?>
	<?php if ($indicador_global->SortUrl($indicador_global->igl_fue) == "") { ?>
		<td><?php echo $indicador_global->igl_fue->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $indicador_global->SortUrl($indicador_global->igl_fue) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $indicador_global->igl_fue->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($indicador_global->igl_fue->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($indicador_global->igl_fue->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($indicador_global->igl_tip->Visible) { // igl_tip ?>
	<?php if ($indicador_global->SortUrl($indicador_global->igl_tip) == "") { ?>
		<td><?php echo $indicador_global->igl_tip->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $indicador_global->SortUrl($indicador_global->igl_tip) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $indicador_global->igl_tip->FldCaption() ?></td><td style="width: 10px;"><?php if ($indicador_global->igl_tip->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($indicador_global->igl_tip->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($indicador_global->igl_cal->Visible) { // igl_cal ?>
	<?php if ($indicador_global->SortUrl($indicador_global->igl_cal) == "") { ?>
		<td><?php echo $indicador_global->igl_cal->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $indicador_global->SortUrl($indicador_global->igl_cal) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $indicador_global->igl_cal->FldCaption() ?></td><td style="width: 10px;"><?php if ($indicador_global->igl_cal->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($indicador_global->igl_cal->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($indicador_global->igl_ord->Visible) { // igl_ord ?>
	<?php if ($indicador_global->SortUrl($indicador_global->igl_ord) == "") { ?>
		<td><?php echo $indicador_global->igl_ord->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $indicador_global->SortUrl($indicador_global->igl_ord) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $indicador_global->igl_ord->FldCaption() ?></td><td style="width: 10px;"><?php if ($indicador_global->igl_ord->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($indicador_global->igl_ord->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$indicador_global_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($indicador_global->ExportAll && $indicador_global->Export <> "") {
	$indicador_global_list->lStopRec = $indicador_global_list->lTotalRecs;
} else {
	$indicador_global_list->lStopRec = $indicador_global_list->lStartRec + $indicador_global_list->lDisplayRecs - 1; // Set the last record to display
}
$indicador_global_list->lRecCount = $indicador_global_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $indicador_global_list->lStartRec > 1)
		$rs->Move($indicador_global_list->lStartRec - 1);
}

// Initialize aggregate
$indicador_global->RowType = EW_ROWTYPE_AGGREGATEINIT;
$indicador_global_list->RenderRow();
$indicador_global_list->lRowCnt = 0;
while (($indicador_global->CurrentAction == "gridadd" || !$rs->EOF) &&
	$indicador_global_list->lRecCount < $indicador_global_list->lStopRec) {
	$indicador_global_list->lRecCount++;
	if (intval($indicador_global_list->lRecCount) >= intval($indicador_global_list->lStartRec)) {
		$indicador_global_list->lRowCnt++;

	// Init row class and style
	$indicador_global->CssClass = "";
	$indicador_global->CssStyle = "";
	$indicador_global->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($indicador_global->CurrentAction == "gridadd") {
		$indicador_global_list->LoadDefaultValues(); // Load default values
	} else {
		$indicador_global_list->LoadRowValues($rs); // Load row values
	}
	$indicador_global->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$indicador_global_list->RenderRow();

	// Render list options
	$indicador_global_list->RenderListOptions();
?>
	<tr<?php echo $indicador_global->RowAttributes() ?>>
<?php

// Render list options (body, left)
$indicador_global_list->ListOptions->Render("body", "left");
?>
	<?php if ($indicador_global->igl_cod->Visible) { // igl_cod ?>
		<td<?php echo $indicador_global->igl_cod->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_cod->ViewAttributes() ?>><?php echo $indicador_global->igl_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($indicador_global->igl_uni_cod->Visible) { // igl_uni_cod ?>
		<td<?php echo $indicador_global->igl_uni_cod->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_uni_cod->ViewAttributes() ?>><?php echo $indicador_global->igl_uni_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($indicador_global->igl_nom->Visible) { // igl_nom ?>
		<td<?php echo $indicador_global->igl_nom->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_nom->ViewAttributes() ?>><?php echo $indicador_global->igl_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($indicador_global->igl_des->Visible) { // igl_des ?>
		<td<?php echo $indicador_global->igl_des->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_des->ViewAttributes() ?>><?php echo $indicador_global->igl_des->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($indicador_global->igl_def->Visible) { // igl_def ?>
		<td<?php echo $indicador_global->igl_def->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_def->ViewAttributes() ?>><?php echo $indicador_global->igl_def->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($indicador_global->igl_mca->Visible) { // igl_mca ?>
		<td<?php echo $indicador_global->igl_mca->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_mca->ViewAttributes() ?>><?php echo $indicador_global->igl_mca->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($indicador_global->igl_mve->Visible) { // igl_mve ?>
		<td<?php echo $indicador_global->igl_mve->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_mve->ViewAttributes() ?>><?php echo $indicador_global->igl_mve->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($indicador_global->igl_fue->Visible) { // igl_fue ?>
		<td<?php echo $indicador_global->igl_fue->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_fue->ViewAttributes() ?>><?php echo $indicador_global->igl_fue->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($indicador_global->igl_tip->Visible) { // igl_tip ?>
		<td<?php echo $indicador_global->igl_tip->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_tip->ViewAttributes() ?>><?php echo $indicador_global->igl_tip->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($indicador_global->igl_cal->Visible) { // igl_cal ?>
		<td<?php echo $indicador_global->igl_cal->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_cal->ViewAttributes() ?>><?php echo $indicador_global->igl_cal->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($indicador_global->igl_ord->Visible) { // igl_ord ?>
		<td<?php echo $indicador_global->igl_ord->CellAttributes() ?>>
<div<?php echo $indicador_global->igl_ord->ViewAttributes() ?>><?php echo $indicador_global->igl_ord->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$indicador_global_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($indicador_global->CurrentAction <> "gridadd")
		$rs->MoveNext();
}
?>
</tbody>
</table>
<?php } ?>
</div>
</form>
<?php

// Close recordset
if ($rs)
	$rs->Close();
?>
<?php if ($indicador_global->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($indicador_global->CurrentAction <> "gridadd" && $indicador_global->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($indicador_global_list->Pager)) $indicador_global_list->Pager = new cPrevNextPager($indicador_global_list->lStartRec, $indicador_global_list->lDisplayRecs, $indicador_global_list->lTotalRecs) ?>
<?php if ($indicador_global_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($indicador_global_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $indicador_global_list->PageUrl() ?>start=<?php echo $indicador_global_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($indicador_global_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $indicador_global_list->PageUrl() ?>start=<?php echo $indicador_global_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $indicador_global_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($indicador_global_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $indicador_global_list->PageUrl() ?>start=<?php echo $indicador_global_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($indicador_global_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $indicador_global_list->PageUrl() ?>start=<?php echo $indicador_global_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $indicador_global_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $indicador_global_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $indicador_global_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $indicador_global_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($indicador_global_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($indicador_global_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="indicador_global">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($indicador_global_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($indicador_global_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($indicador_global_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($indicador_global->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($indicador_global_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $indicador_global_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($indicador_global->Export == "" && $indicador_global->CurrentAction == "") { ?>
<?php } ?>
<?php if ($indicador_global->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$indicador_global_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cindicador_global_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'indicador_global';

	// Page object name
	var $PageObjName = 'indicador_global_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $indicador_global;
		if ($indicador_global->UseTokenInUrl) $PageUrl .= "t=" . $indicador_global->TableVar . "&"; // Add page token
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
		global $objForm, $indicador_global;
		if ($indicador_global->UseTokenInUrl) {
			if ($objForm)
				return ($indicador_global->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($indicador_global->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cindicador_global_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (indicador_global)
		$GLOBALS["indicador_global"] = new cindicador_global();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["indicador_global"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "indicador_globaldelete.php";
		$this->MultiUpdateUrl = "indicador_globalupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'indicador_global', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();

		// List options
		$this->ListOptions = new cListOptions();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $indicador_global;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$indicador_global->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$indicador_global->Export = $_POST["exporttype"];
		} else {
			$indicador_global->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $indicador_global->Export; // Get export parameter, used in header
		$gsExportFile = $indicador_global->TableVar; // Get export file, used in header
		if ($indicador_global->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($indicador_global->Export == "word") {
			header('Content-Type: application/vnd.ms-word');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.doc');
		}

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

	// Class variables
	var $ListOptions; // List options
	var $lDisplayRecs = 20;
	var $lStartRec;
	var $lStopRec;
	var $lTotalRecs = 0;
	var $lRecRange = 10;
	var $sSrchWhere = ""; // Search WHERE clause
	var $lRecCnt = 0; // Record count
	var $lEditRowCnt;
	var $lRowCnt;
	var $lRowIndex; // Row index
	var $lRecPerRow = 0;
	var $lColCnt = 0;
	var $sDbMasterFilter = ""; // Master filter
	var $sDbDetailFilter = ""; // Detail filter
	var $bMasterRecordExists;	
	var $sMultiSelectKey;
	var $RestoreSearch;

	//
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsSearchError, $Security, $indicador_global;

		// Search filters
		$sSrchAdvanced = ""; // Advanced search filter
		$sSrchBasic = ""; // Basic search filter
		$sFilter = "";
		if ($this->IsPageRequest()) { // Validate request

			// Set up records per page
			$this->SetUpDisplayRecs();

			// Handle reset command
			$this->ResetCmd();

			// Set up list options
			$this->SetupListOptions();

			// Get basic search values
			$this->LoadBasicSearchValues();

			// Restore search parms from Session
			$this->RestoreSearchParms();

			// Call Recordset SearchValidated event
			$indicador_global->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($indicador_global->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $indicador_global->getRecordsPerPage(); // Restore from Session
		} else {
			$this->lDisplayRecs = 20; // Load default
		}

		// Load Sorting Order
		$this->LoadSortOrder();

		// Build search criteria
		if ($sSrchAdvanced <> "")
			$this->sSrchWhere = ($this->sSrchWhere <> "") ? "(" . $this->sSrchWhere . ") AND (" . $sSrchAdvanced . ")" : $sSrchAdvanced;
		if ($sSrchBasic <> "")
			$this->sSrchWhere = ($this->sSrchWhere <> "") ? "(" . $this->sSrchWhere . ") AND (" . $sSrchBasic. ")" : $sSrchBasic;

		// Call Recordset_Searching event
		$indicador_global->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$indicador_global->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$indicador_global->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $indicador_global->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$indicador_global->setSessionWhere($sFilter);
		$indicador_global->CurrentFilter = "";

		// Export data only
		if (in_array($indicador_global->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($indicador_global->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $indicador_global;
		$sWrk = @$_GET[EW_TABLE_REC_PER_PAGE];
		if ($sWrk <> "") {
			if (is_numeric($sWrk)) {
				$this->lDisplayRecs = intval($sWrk);
			} else {
				if (strtolower($sWrk) == "all") { // Display all records
					$this->lDisplayRecs = -1;
				} else {
					$this->lDisplayRecs = 20; // Non-numeric, load default
				}
			}
			$indicador_global->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$indicador_global->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $indicador_global;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $indicador_global->igl_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $indicador_global->igl_des, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $indicador_global->igl_def, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $indicador_global->igl_mca, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $indicador_global->igl_mve, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $indicador_global->igl_fue, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $indicador_global->igl_cal, $Keyword);
		return $sWhere;
	}

	// Build basic search SQL
	function BuildBasicSearchSql(&$Where, &$Fld, $Keyword) {
		$sFldExpression = ($Fld->FldVirtualExpression <> "") ? $Fld->FldVirtualExpression : $Fld->FldExpression;
		$lFldDataType = ($Fld->FldIsVirtual) ? EW_DATATYPE_STRING : $Fld->FldDataType;
		if ($lFldDataType == EW_DATATYPE_NUMBER) {
			$sWrk = $sFldExpression . " = " . ew_QuotedValue($Keyword, $lFldDataType);
		} else {
			$sWrk = $sFldExpression . " LIKE " . ew_QuotedValue("%" . $Keyword . "%", $lFldDataType);
		}
		if ($Where <> "") $Where .= " OR ";
		$Where .= $sWrk;
	}

	// Return basic search WHERE clause based on search keyword and type
	function BasicSearchWhere() {
		global $Security, $indicador_global;
		$sSearchStr = "";
		$sSearchKeyword = $indicador_global->BasicSearchKeyword;
		$sSearchType = $indicador_global->BasicSearchType;
		if ($sSearchKeyword <> "") {
			$sSearch = trim($sSearchKeyword);
			if ($sSearchType <> "") {
				while (strpos($sSearch, "  ") !== FALSE)
					$sSearch = str_replace("  ", " ", $sSearch);
				$arKeyword = explode(" ", trim($sSearch));
				foreach ($arKeyword as $sKeyword) {
					if ($sSearchStr <> "") $sSearchStr .= " " . $sSearchType . " ";
					$sSearchStr .= "(" . $this->BasicSearchSQL($sKeyword) . ")";
				}
			} else {
				$sSearchStr = $this->BasicSearchSQL($sSearch);
			}
		}
		if ($sSearchKeyword <> "") {
			$indicador_global->setSessionBasicSearchKeyword($sSearchKeyword);
			$indicador_global->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $indicador_global;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$indicador_global->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $indicador_global;
		$indicador_global->setSessionBasicSearchKeyword("");
		$indicador_global->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $indicador_global;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$indicador_global->BasicSearchKeyword = $indicador_global->getSessionBasicSearchKeyword();
			$indicador_global->BasicSearchType = $indicador_global->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $indicador_global;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$indicador_global->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$indicador_global->CurrentOrderType = @$_GET["ordertype"];
			$indicador_global->UpdateSort($indicador_global->igl_cod); // igl_cod
			$indicador_global->UpdateSort($indicador_global->igl_uni_cod); // igl_uni_cod
			$indicador_global->UpdateSort($indicador_global->igl_nom); // igl_nom
			$indicador_global->UpdateSort($indicador_global->igl_des); // igl_des
			$indicador_global->UpdateSort($indicador_global->igl_def); // igl_def
			$indicador_global->UpdateSort($indicador_global->igl_mca); // igl_mca
			$indicador_global->UpdateSort($indicador_global->igl_mve); // igl_mve
			$indicador_global->UpdateSort($indicador_global->igl_fue); // igl_fue
			$indicador_global->UpdateSort($indicador_global->igl_tip); // igl_tip
			$indicador_global->UpdateSort($indicador_global->igl_cal); // igl_cal
			$indicador_global->UpdateSort($indicador_global->igl_ord); // igl_ord
			$indicador_global->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $indicador_global;
		$sOrderBy = $indicador_global->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($indicador_global->SqlOrderBy() <> "") {
				$sOrderBy = $indicador_global->SqlOrderBy();
				$indicador_global->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $indicador_global;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$indicador_global->setSessionOrderBy($sOrderBy);
				$indicador_global->igl_cod->setSort("");
				$indicador_global->igl_uni_cod->setSort("");
				$indicador_global->igl_nom->setSort("");
				$indicador_global->igl_des->setSort("");
				$indicador_global->igl_def->setSort("");
				$indicador_global->igl_mca->setSort("");
				$indicador_global->igl_mve->setSort("");
				$indicador_global->igl_fue->setSort("");
				$indicador_global->igl_tip->setSort("");
				$indicador_global->igl_cal->setSort("");
				$indicador_global->igl_ord->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$indicador_global->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $indicador_global;

		// "view"
		$this->ListOptions->Add("view");
		$item =& $this->ListOptions->Items["view"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// "edit"
		$this->ListOptions->Add("edit");
		$item =& $this->ListOptions->Items["edit"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// "delete"
		$this->ListOptions->Add("delete");
		$item =& $this->ListOptions->Items["delete"];
		$item->CssStyle = "white-space: nowrap;";
		$item->Visible = TRUE;
		$item->OnLeft = FALSE;

		// Call ListOptions_Load event
		$this->ListOptions_Load();
		if ($indicador_global->Export <> "" ||
			$indicador_global->CurrentAction == "gridadd" ||
			$indicador_global->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $indicador_global;
		$this->ListOptions->LoadDefault();

		// "view"
		$oListOpt =& $this->ListOptions->Items["view"];
		if ($oListOpt->Visible)
			$oListOpt->Body = "<a href=\"" . $this->ViewUrl . "\">" . $Language->Phrase("ViewLink") . "</a>";

		// "edit"
		$oListOpt =& $this->ListOptions->Items["edit"];
		if ($oListOpt->Visible) {
			$oListOpt->Body = "<a href=\"" . $this->EditUrl . "\">" . $Language->Phrase("EditLink") . "</a>";
		}

		// "delete"
		$oListOpt =& $this->ListOptions->Items["delete"];
		if ($oListOpt->Visible)
			$oListOpt->Body = "<a" . "" . " href=\"" . $this->DeleteUrl . "\">" . $Language->Phrase("DeleteLink") . "</a>";
		$this->RenderListOptionsExt();

		// Call ListOptions_Rendered event
		$this->ListOptions_Rendered();
	}

	function RenderListOptionsExt() {
		global $Security, $Language, $indicador_global;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $indicador_global;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$indicador_global->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$indicador_global->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $indicador_global->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$indicador_global->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$indicador_global->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$indicador_global->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $indicador_global;
		$indicador_global->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$indicador_global->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $indicador_global;

		// Call Recordset Selecting event
		$indicador_global->Recordset_Selecting($indicador_global->CurrentFilter);

		// Load List page SQL
		$sSql = $indicador_global->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$indicador_global->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $indicador_global;
		$sFilter = $indicador_global->KeyFilter();

		// Call Row Selecting event
		$indicador_global->Row_Selecting($sFilter);

		// Load SQL based on filter
		$indicador_global->CurrentFilter = $sFilter;
		$sSql = $indicador_global->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$indicador_global->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $indicador_global;
		$indicador_global->igl_cod->setDbValue($rs->fields('igl_cod'));
		$indicador_global->igl_uni_cod->setDbValue($rs->fields('igl_uni_cod'));
		$indicador_global->igl_nom->setDbValue($rs->fields('igl_nom'));
		$indicador_global->igl_des->setDbValue($rs->fields('igl_des'));
		$indicador_global->igl_def->setDbValue($rs->fields('igl_def'));
		$indicador_global->igl_mca->setDbValue($rs->fields('igl_mca'));
		$indicador_global->igl_mve->setDbValue($rs->fields('igl_mve'));
		$indicador_global->igl_fue->setDbValue($rs->fields('igl_fue'));
		$indicador_global->igl_tip->setDbValue($rs->fields('igl_tip'));
		$indicador_global->igl_cal->setDbValue($rs->fields('igl_cal'));
		$indicador_global->igl_ord->setDbValue($rs->fields('igl_ord'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $indicador_global;

		// Initialize URLs
		$this->ViewUrl = $indicador_global->ViewUrl();
		$this->EditUrl = $indicador_global->EditUrl();
		$this->InlineEditUrl = $indicador_global->InlineEditUrl();
		$this->CopyUrl = $indicador_global->CopyUrl();
		$this->InlineCopyUrl = $indicador_global->InlineCopyUrl();
		$this->DeleteUrl = $indicador_global->DeleteUrl();

		// Call Row_Rendering event
		$indicador_global->Row_Rendering();

		// Common render codes for all row types
		// igl_cod

		$indicador_global->igl_cod->CellCssStyle = ""; $indicador_global->igl_cod->CellCssClass = "";
		$indicador_global->igl_cod->CellAttrs = array(); $indicador_global->igl_cod->ViewAttrs = array(); $indicador_global->igl_cod->EditAttrs = array();

		// igl_uni_cod
		$indicador_global->igl_uni_cod->CellCssStyle = ""; $indicador_global->igl_uni_cod->CellCssClass = "";
		$indicador_global->igl_uni_cod->CellAttrs = array(); $indicador_global->igl_uni_cod->ViewAttrs = array(); $indicador_global->igl_uni_cod->EditAttrs = array();

		// igl_nom
		$indicador_global->igl_nom->CellCssStyle = ""; $indicador_global->igl_nom->CellCssClass = "";
		$indicador_global->igl_nom->CellAttrs = array(); $indicador_global->igl_nom->ViewAttrs = array(); $indicador_global->igl_nom->EditAttrs = array();

		// igl_des
		$indicador_global->igl_des->CellCssStyle = ""; $indicador_global->igl_des->CellCssClass = "";
		$indicador_global->igl_des->CellAttrs = array(); $indicador_global->igl_des->ViewAttrs = array(); $indicador_global->igl_des->EditAttrs = array();

		// igl_def
		$indicador_global->igl_def->CellCssStyle = ""; $indicador_global->igl_def->CellCssClass = "";
		$indicador_global->igl_def->CellAttrs = array(); $indicador_global->igl_def->ViewAttrs = array(); $indicador_global->igl_def->EditAttrs = array();

		// igl_mca
		$indicador_global->igl_mca->CellCssStyle = ""; $indicador_global->igl_mca->CellCssClass = "";
		$indicador_global->igl_mca->CellAttrs = array(); $indicador_global->igl_mca->ViewAttrs = array(); $indicador_global->igl_mca->EditAttrs = array();

		// igl_mve
		$indicador_global->igl_mve->CellCssStyle = ""; $indicador_global->igl_mve->CellCssClass = "";
		$indicador_global->igl_mve->CellAttrs = array(); $indicador_global->igl_mve->ViewAttrs = array(); $indicador_global->igl_mve->EditAttrs = array();

		// igl_fue
		$indicador_global->igl_fue->CellCssStyle = ""; $indicador_global->igl_fue->CellCssClass = "";
		$indicador_global->igl_fue->CellAttrs = array(); $indicador_global->igl_fue->ViewAttrs = array(); $indicador_global->igl_fue->EditAttrs = array();

		// igl_tip
		$indicador_global->igl_tip->CellCssStyle = ""; $indicador_global->igl_tip->CellCssClass = "";
		$indicador_global->igl_tip->CellAttrs = array(); $indicador_global->igl_tip->ViewAttrs = array(); $indicador_global->igl_tip->EditAttrs = array();

		// igl_cal
		$indicador_global->igl_cal->CellCssStyle = ""; $indicador_global->igl_cal->CellCssClass = "";
		$indicador_global->igl_cal->CellAttrs = array(); $indicador_global->igl_cal->ViewAttrs = array(); $indicador_global->igl_cal->EditAttrs = array();

		// igl_ord
		$indicador_global->igl_ord->CellCssStyle = ""; $indicador_global->igl_ord->CellCssClass = "";
		$indicador_global->igl_ord->CellAttrs = array(); $indicador_global->igl_ord->ViewAttrs = array(); $indicador_global->igl_ord->EditAttrs = array();
		if ($indicador_global->RowType == EW_ROWTYPE_VIEW) { // View row

			// igl_cod
			$indicador_global->igl_cod->ViewValue = $indicador_global->igl_cod->CurrentValue;
			$indicador_global->igl_cod->CssStyle = "";
			$indicador_global->igl_cod->CssClass = "";
			$indicador_global->igl_cod->ViewCustomAttributes = "";

			// igl_uni_cod
			if (strval($indicador_global->igl_uni_cod->CurrentValue) <> "") {
				$sFilterWrk = "`uni_cod` = " . ew_AdjustSql($indicador_global->igl_uni_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `uni_nom` FROM `unidad`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$indicador_global->igl_uni_cod->ViewValue = $rswrk->fields('uni_nom');
					$rswrk->Close();
				} else {
					$indicador_global->igl_uni_cod->ViewValue = $indicador_global->igl_uni_cod->CurrentValue;
				}
			} else {
				$indicador_global->igl_uni_cod->ViewValue = NULL;
			}
			$indicador_global->igl_uni_cod->CssStyle = "";
			$indicador_global->igl_uni_cod->CssClass = "";
			$indicador_global->igl_uni_cod->ViewCustomAttributes = "";

			// igl_nom
			$indicador_global->igl_nom->ViewValue = $indicador_global->igl_nom->CurrentValue;
			$indicador_global->igl_nom->CssStyle = "";
			$indicador_global->igl_nom->CssClass = "";
			$indicador_global->igl_nom->ViewCustomAttributes = "";

			// igl_des
			$indicador_global->igl_des->ViewValue = $indicador_global->igl_des->CurrentValue;
			$indicador_global->igl_des->CssStyle = "";
			$indicador_global->igl_des->CssClass = "";
			$indicador_global->igl_des->ViewCustomAttributes = "";

			// igl_def
			$indicador_global->igl_def->ViewValue = $indicador_global->igl_def->CurrentValue;
			$indicador_global->igl_def->CssStyle = "";
			$indicador_global->igl_def->CssClass = "";
			$indicador_global->igl_def->ViewCustomAttributes = "";

			// igl_mca
			$indicador_global->igl_mca->ViewValue = $indicador_global->igl_mca->CurrentValue;
			$indicador_global->igl_mca->CssStyle = "";
			$indicador_global->igl_mca->CssClass = "";
			$indicador_global->igl_mca->ViewCustomAttributes = "";

			// igl_mve
			$indicador_global->igl_mve->ViewValue = $indicador_global->igl_mve->CurrentValue;
			$indicador_global->igl_mve->CssStyle = "";
			$indicador_global->igl_mve->CssClass = "";
			$indicador_global->igl_mve->ViewCustomAttributes = "";

			// igl_fue
			$indicador_global->igl_fue->ViewValue = $indicador_global->igl_fue->CurrentValue;
			$indicador_global->igl_fue->CssStyle = "";
			$indicador_global->igl_fue->CssClass = "";
			$indicador_global->igl_fue->ViewCustomAttributes = "";

			// igl_tip
			if (strval($indicador_global->igl_tip->CurrentValue) <> "") {
				switch ($indicador_global->igl_tip->CurrentValue) {
					case "1":
						$indicador_global->igl_tip->ViewValue = "Acumulable";
						break;
					case "0":
						$indicador_global->igl_tip->ViewValue = "No acumulable";
						break;
					default:
						$indicador_global->igl_tip->ViewValue = $indicador_global->igl_tip->CurrentValue;
				}
			} else {
				$indicador_global->igl_tip->ViewValue = NULL;
			}
			$indicador_global->igl_tip->CssStyle = "";
			$indicador_global->igl_tip->CssClass = "";
			$indicador_global->igl_tip->ViewCustomAttributes = "";

			// igl_cal
			if (strval($indicador_global->igl_cal->CurrentValue) <> "") {
				switch ($indicador_global->igl_cal->CurrentValue) {
					case "MAX":
						$indicador_global->igl_cal->ViewValue = "Maximo";
						break;
					case "MIN":
						$indicador_global->igl_cal->ViewValue = "Minimo";
						break;
					case "AVG":
						$indicador_global->igl_cal->ViewValue = "Promedio";
						break;
					case "SUM":
						$indicador_global->igl_cal->ViewValue = "Suma";
						break;
					default:
						$indicador_global->igl_cal->ViewValue = $indicador_global->igl_cal->CurrentValue;
				}
			} else {
				$indicador_global->igl_cal->ViewValue = NULL;
			}
			$indicador_global->igl_cal->CssStyle = "";
			$indicador_global->igl_cal->CssClass = "";
			$indicador_global->igl_cal->ViewCustomAttributes = "";

			// igl_ord
			$indicador_global->igl_ord->ViewValue = $indicador_global->igl_ord->CurrentValue;
			$indicador_global->igl_ord->ViewValue = ew_FormatNumber($indicador_global->igl_ord->ViewValue, 0, -2, 0, -2);
			$indicador_global->igl_ord->CssStyle = "";
			$indicador_global->igl_ord->CssClass = "";
			$indicador_global->igl_ord->ViewCustomAttributes = "";

			// igl_cod
			$indicador_global->igl_cod->HrefValue = "";
			$indicador_global->igl_cod->TooltipValue = "";

			// igl_uni_cod
			$indicador_global->igl_uni_cod->HrefValue = "";
			$indicador_global->igl_uni_cod->TooltipValue = "";

			// igl_nom
			$indicador_global->igl_nom->HrefValue = "";
			$indicador_global->igl_nom->TooltipValue = "";

			// igl_des
			$indicador_global->igl_des->HrefValue = "";
			$indicador_global->igl_des->TooltipValue = "";

			// igl_def
			$indicador_global->igl_def->HrefValue = "";
			$indicador_global->igl_def->TooltipValue = "";

			// igl_mca
			$indicador_global->igl_mca->HrefValue = "";
			$indicador_global->igl_mca->TooltipValue = "";

			// igl_mve
			$indicador_global->igl_mve->HrefValue = "";
			$indicador_global->igl_mve->TooltipValue = "";

			// igl_fue
			$indicador_global->igl_fue->HrefValue = "";
			$indicador_global->igl_fue->TooltipValue = "";

			// igl_tip
			$indicador_global->igl_tip->HrefValue = "";
			$indicador_global->igl_tip->TooltipValue = "";

			// igl_cal
			$indicador_global->igl_cal->HrefValue = "";
			$indicador_global->igl_cal->TooltipValue = "";

			// igl_ord
			$indicador_global->igl_ord->HrefValue = "";
			$indicador_global->igl_ord->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($indicador_global->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$indicador_global->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $indicador_global;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $indicador_global->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($indicador_global->ExportAll) {
			$this->lDisplayRecs = $this->lTotalRecs;
			$this->lStopRec = $this->lTotalRecs;
		} else { // Export one page only
			$this->SetUpStartRec(); // Set up start record position

			// Set the last record to display
			if ($this->lDisplayRecs < 0) {
				$this->lStopRec = $this->lTotalRecs;
			} else {
				$this->lStopRec = $this->lStartRec + $this->lDisplayRecs - 1;
			}
		}
		if ($bSelectLimit)
			$rs = $this->LoadRecordset($this->lStartRec-1, $this->lDisplayRecs);
		if (!$rs) {
			header("Content-Type:"); // Remove header
			header("Content-Disposition:");
			$this->ShowMessage();
			return;
		}
		if ($indicador_global->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($indicador_global, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($indicador_global->igl_cod);
				$ExportDoc->ExportCaption($indicador_global->igl_uni_cod);
				$ExportDoc->ExportCaption($indicador_global->igl_tip);
				$ExportDoc->ExportCaption($indicador_global->igl_cal);
				$ExportDoc->ExportCaption($indicador_global->igl_ord);
				$ExportDoc->EndExportRow();
			}
		}

		// Move to first record
		$this->lRecCnt = $this->lStartRec - 1;
		if (!$rs->EOF) {
			$rs->MoveFirst();
			if (!$bSelectLimit && $this->lStartRec > 1)
				$rs->Move($this->lStartRec - 1);
		}
		while (!$rs->EOF && $this->lRecCnt < $this->lStopRec) {
			$this->lRecCnt++;
			if (intval($this->lRecCnt) >= intval($this->lStartRec)) {
				$this->LoadRowValues($rs);

				// Render row
				$indicador_global->CssClass = "";
				$indicador_global->CssStyle = "";
				$indicador_global->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($indicador_global->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('igl_cod', $indicador_global->igl_cod->ExportValue($indicador_global->Export, $indicador_global->ExportOriginalValue));
					$XmlDoc->AddField('igl_uni_cod', $indicador_global->igl_uni_cod->ExportValue($indicador_global->Export, $indicador_global->ExportOriginalValue));
					$XmlDoc->AddField('igl_tip', $indicador_global->igl_tip->ExportValue($indicador_global->Export, $indicador_global->ExportOriginalValue));
					$XmlDoc->AddField('igl_cal', $indicador_global->igl_cal->ExportValue($indicador_global->Export, $indicador_global->ExportOriginalValue));
					$XmlDoc->AddField('igl_ord', $indicador_global->igl_ord->ExportValue($indicador_global->Export, $indicador_global->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($indicador_global->igl_cod);
					$ExportDoc->ExportField($indicador_global->igl_uni_cod);
					$ExportDoc->ExportField($indicador_global->igl_tip);
					$ExportDoc->ExportField($indicador_global->igl_cal);
					$ExportDoc->ExportField($indicador_global->igl_ord);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($indicador_global->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($indicador_global->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($indicador_global->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($indicador_global->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($indicador_global->ExportReturnUrl());
		} else {
			echo $ExportDoc->Text;
		}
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

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}

	// ListOptions Load event
	function ListOptions_Load() {

		// Example: 
		//$this->ListOptions->Add("new");
		//$this->ListOptions->Items["new"]->OnLeft = TRUE; // Link on left
		//$this->ListOptions->MoveItem("new", 0); // Move to first column

	}

	// ListOptions Rendered event
	function ListOptions_Rendered() {

		// Example: 
		//$this->ListOptions->Items["new"]->Body = "xxx";

	}
}
?>
