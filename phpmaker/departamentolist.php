<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "departamentoinfo.php" ?>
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
$departamento_list = new cdepartamento_list();
$Page =& $departamento_list;

// Page init
$departamento_list->Page_Init();

// Page main
$departamento_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($departamento->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var departamento_list = new ew_Page("departamento_list");

// page properties
departamento_list.PageID = "list"; // page ID
departamento_list.FormID = "fdepartamentolist"; // form ID
var EW_PAGE_ID = departamento_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
departamento_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
departamento_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
departamento_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($departamento->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$departamento_list->lTotalRecs = $departamento->SelectRecordCount();
	} else {
		if ($rs = $departamento_list->LoadRecordset())
			$departamento_list->lTotalRecs = $rs->RecordCount();
	}
	$departamento_list->lStartRec = 1;
	if ($departamento_list->lDisplayRecs <= 0 || ($departamento->Export <> "" && $departamento->ExportAll)) // Display all records
		$departamento_list->lDisplayRecs = $departamento_list->lTotalRecs;
	if (!($departamento->Export <> "" && $departamento->ExportAll))
		$departamento_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $departamento_list->LoadRecordset($departamento_list->lStartRec-1, $departamento_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $departamento->TableCaption() ?>
<?php if ($departamento->Export == "" && $departamento->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $departamento_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $departamento_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $departamento_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $departamento_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($departamento->Export == "" && $departamento->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(departamento_list);" style="text-decoration: none;"><img id="departamento_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="departamento_list_SearchPanel">
<form name="fdepartamentolistsrch" id="fdepartamentolistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="departamento">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($departamento->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $departamento_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($departamento->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($departamento->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($departamento->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$departamento_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fdepartamentolist" id="fdepartamentolist" class="ewForm" action="" method="post">
<div id="gmp_departamento" class="ewGridMiddlePanel">
<?php if ($departamento_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $departamento->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$departamento_list->RenderListOptions();

// Render list options (header, left)
$departamento_list->ListOptions->Render("header", "left");
?>
<?php if ($departamento->dep_pai_cod->Visible) { // dep_pai_cod ?>
	<?php if ($departamento->SortUrl($departamento->dep_pai_cod) == "") { ?>
		<td><?php echo $departamento->dep_pai_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $departamento->SortUrl($departamento->dep_pai_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $departamento->dep_pai_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($departamento->dep_pai_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($departamento->dep_pai_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($departamento->dep_cod->Visible) { // dep_cod ?>
	<?php if ($departamento->SortUrl($departamento->dep_cod) == "") { ?>
		<td><?php echo $departamento->dep_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $departamento->SortUrl($departamento->dep_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $departamento->dep_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($departamento->dep_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($departamento->dep_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($departamento->dep_nom->Visible) { // dep_nom ?>
	<?php if ($departamento->SortUrl($departamento->dep_nom) == "") { ?>
		<td><?php echo $departamento->dep_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $departamento->SortUrl($departamento->dep_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $departamento->dep_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($departamento->dep_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($departamento->dep_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($departamento->dep_abr->Visible) { // dep_abr ?>
	<?php if ($departamento->SortUrl($departamento->dep_abr) == "") { ?>
		<td><?php echo $departamento->dep_abr->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $departamento->SortUrl($departamento->dep_abr) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $departamento->dep_abr->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($departamento->dep_abr->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($departamento->dep_abr->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($departamento->dep_pob->Visible) { // dep_pob ?>
	<?php if ($departamento->SortUrl($departamento->dep_pob) == "") { ?>
		<td><?php echo $departamento->dep_pob->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $departamento->SortUrl($departamento->dep_pob) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $departamento->dep_pob->FldCaption() ?></td><td style="width: 10px;"><?php if ($departamento->dep_pob->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($departamento->dep_pob->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($departamento->dep_hom->Visible) { // dep_hom ?>
	<?php if ($departamento->SortUrl($departamento->dep_hom) == "") { ?>
		<td><?php echo $departamento->dep_hom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $departamento->SortUrl($departamento->dep_hom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $departamento->dep_hom->FldCaption() ?></td><td style="width: 10px;"><?php if ($departamento->dep_hom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($departamento->dep_hom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($departamento->dep_muj->Visible) { // dep_muj ?>
	<?php if ($departamento->SortUrl($departamento->dep_muj) == "") { ?>
		<td><?php echo $departamento->dep_muj->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $departamento->SortUrl($departamento->dep_muj) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $departamento->dep_muj->FldCaption() ?></td><td style="width: 10px;"><?php if ($departamento->dep_muj->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($departamento->dep_muj->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($departamento->dep_viv->Visible) { // dep_viv ?>
	<?php if ($departamento->SortUrl($departamento->dep_viv) == "") { ?>
		<td><?php echo $departamento->dep_viv->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $departamento->SortUrl($departamento->dep_viv) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $departamento->dep_viv->FldCaption() ?></td><td style="width: 10px;"><?php if ($departamento->dep_viv->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($departamento->dep_viv->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$departamento_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($departamento->ExportAll && $departamento->Export <> "") {
	$departamento_list->lStopRec = $departamento_list->lTotalRecs;
} else {
	$departamento_list->lStopRec = $departamento_list->lStartRec + $departamento_list->lDisplayRecs - 1; // Set the last record to display
}
$departamento_list->lRecCount = $departamento_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $departamento_list->lStartRec > 1)
		$rs->Move($departamento_list->lStartRec - 1);
}

// Initialize aggregate
$departamento->RowType = EW_ROWTYPE_AGGREGATEINIT;
$departamento_list->RenderRow();
$departamento_list->lRowCnt = 0;
while (($departamento->CurrentAction == "gridadd" || !$rs->EOF) &&
	$departamento_list->lRecCount < $departamento_list->lStopRec) {
	$departamento_list->lRecCount++;
	if (intval($departamento_list->lRecCount) >= intval($departamento_list->lStartRec)) {
		$departamento_list->lRowCnt++;

	// Init row class and style
	$departamento->CssClass = "";
	$departamento->CssStyle = "";
	$departamento->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($departamento->CurrentAction == "gridadd") {
		$departamento_list->LoadDefaultValues(); // Load default values
	} else {
		$departamento_list->LoadRowValues($rs); // Load row values
	}
	$departamento->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$departamento_list->RenderRow();

	// Render list options
	$departamento_list->RenderListOptions();
?>
	<tr<?php echo $departamento->RowAttributes() ?>>
<?php

// Render list options (body, left)
$departamento_list->ListOptions->Render("body", "left");
?>
	<?php if ($departamento->dep_pai_cod->Visible) { // dep_pai_cod ?>
		<td<?php echo $departamento->dep_pai_cod->CellAttributes() ?>>
<div<?php echo $departamento->dep_pai_cod->ViewAttributes() ?>><?php echo $departamento->dep_pai_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($departamento->dep_cod->Visible) { // dep_cod ?>
		<td<?php echo $departamento->dep_cod->CellAttributes() ?>>
<div<?php echo $departamento->dep_cod->ViewAttributes() ?>><?php echo $departamento->dep_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($departamento->dep_nom->Visible) { // dep_nom ?>
		<td<?php echo $departamento->dep_nom->CellAttributes() ?>>
<div<?php echo $departamento->dep_nom->ViewAttributes() ?>><?php echo $departamento->dep_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($departamento->dep_abr->Visible) { // dep_abr ?>
		<td<?php echo $departamento->dep_abr->CellAttributes() ?>>
<div<?php echo $departamento->dep_abr->ViewAttributes() ?>><?php echo $departamento->dep_abr->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($departamento->dep_pob->Visible) { // dep_pob ?>
		<td<?php echo $departamento->dep_pob->CellAttributes() ?>>
<div<?php echo $departamento->dep_pob->ViewAttributes() ?>><?php echo $departamento->dep_pob->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($departamento->dep_hom->Visible) { // dep_hom ?>
		<td<?php echo $departamento->dep_hom->CellAttributes() ?>>
<div<?php echo $departamento->dep_hom->ViewAttributes() ?>><?php echo $departamento->dep_hom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($departamento->dep_muj->Visible) { // dep_muj ?>
		<td<?php echo $departamento->dep_muj->CellAttributes() ?>>
<div<?php echo $departamento->dep_muj->ViewAttributes() ?>><?php echo $departamento->dep_muj->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($departamento->dep_viv->Visible) { // dep_viv ?>
		<td<?php echo $departamento->dep_viv->CellAttributes() ?>>
<div<?php echo $departamento->dep_viv->ViewAttributes() ?>><?php echo $departamento->dep_viv->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$departamento_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($departamento->CurrentAction <> "gridadd")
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
<?php if ($departamento->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($departamento->CurrentAction <> "gridadd" && $departamento->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($departamento_list->Pager)) $departamento_list->Pager = new cPrevNextPager($departamento_list->lStartRec, $departamento_list->lDisplayRecs, $departamento_list->lTotalRecs) ?>
<?php if ($departamento_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($departamento_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $departamento_list->PageUrl() ?>start=<?php echo $departamento_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($departamento_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $departamento_list->PageUrl() ?>start=<?php echo $departamento_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $departamento_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($departamento_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $departamento_list->PageUrl() ?>start=<?php echo $departamento_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($departamento_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $departamento_list->PageUrl() ?>start=<?php echo $departamento_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $departamento_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $departamento_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $departamento_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $departamento_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($departamento_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($departamento_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="departamento">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($departamento_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($departamento_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($departamento_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($departamento->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($departamento_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $departamento_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($departamento->Export == "" && $departamento->CurrentAction == "") { ?>
<?php } ?>
<?php if ($departamento->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$departamento_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cdepartamento_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'departamento';

	// Page object name
	var $PageObjName = 'departamento_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $departamento;
		if ($departamento->UseTokenInUrl) $PageUrl .= "t=" . $departamento->TableVar . "&"; // Add page token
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
		global $objForm, $departamento;
		if ($departamento->UseTokenInUrl) {
			if ($objForm)
				return ($departamento->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($departamento->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cdepartamento_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (departamento)
		$GLOBALS["departamento"] = new cdepartamento();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["departamento"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "departamentodelete.php";
		$this->MultiUpdateUrl = "departamentoupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'departamento', TRUE);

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
		global $departamento;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$departamento->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$departamento->Export = $_POST["exporttype"];
		} else {
			$departamento->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $departamento->Export; // Get export parameter, used in header
		$gsExportFile = $departamento->TableVar; // Get export file, used in header
		if ($departamento->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($departamento->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $departamento;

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
			$departamento->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($departamento->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $departamento->getRecordsPerPage(); // Restore from Session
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
		$departamento->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$departamento->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$departamento->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $departamento->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$departamento->setSessionWhere($sFilter);
		$departamento->CurrentFilter = "";

		// Export data only
		if (in_array($departamento->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($departamento->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $departamento;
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
			$departamento->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$departamento->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $departamento;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $departamento->dep_nom, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $departamento->dep_abr, $Keyword);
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
		global $Security, $departamento;
		$sSearchStr = "";
		$sSearchKeyword = $departamento->BasicSearchKeyword;
		$sSearchType = $departamento->BasicSearchType;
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
			$departamento->setSessionBasicSearchKeyword($sSearchKeyword);
			$departamento->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $departamento;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$departamento->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $departamento;
		$departamento->setSessionBasicSearchKeyword("");
		$departamento->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $departamento;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$departamento->BasicSearchKeyword = $departamento->getSessionBasicSearchKeyword();
			$departamento->BasicSearchType = $departamento->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $departamento;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$departamento->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$departamento->CurrentOrderType = @$_GET["ordertype"];
			$departamento->UpdateSort($departamento->dep_pai_cod); // dep_pai_cod
			$departamento->UpdateSort($departamento->dep_cod); // dep_cod
			$departamento->UpdateSort($departamento->dep_nom); // dep_nom
			$departamento->UpdateSort($departamento->dep_abr); // dep_abr
			$departamento->UpdateSort($departamento->dep_pob); // dep_pob
			$departamento->UpdateSort($departamento->dep_hom); // dep_hom
			$departamento->UpdateSort($departamento->dep_muj); // dep_muj
			$departamento->UpdateSort($departamento->dep_viv); // dep_viv
			$departamento->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $departamento;
		$sOrderBy = $departamento->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($departamento->SqlOrderBy() <> "") {
				$sOrderBy = $departamento->SqlOrderBy();
				$departamento->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $departamento;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$departamento->setSessionOrderBy($sOrderBy);
				$departamento->dep_pai_cod->setSort("");
				$departamento->dep_cod->setSort("");
				$departamento->dep_nom->setSort("");
				$departamento->dep_abr->setSort("");
				$departamento->dep_pob->setSort("");
				$departamento->dep_hom->setSort("");
				$departamento->dep_muj->setSort("");
				$departamento->dep_viv->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$departamento->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $departamento;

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
		if ($departamento->Export <> "" ||
			$departamento->CurrentAction == "gridadd" ||
			$departamento->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $departamento;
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
		global $Security, $Language, $departamento;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $departamento;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$departamento->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$departamento->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $departamento->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$departamento->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$departamento->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$departamento->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $departamento;
		$departamento->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$departamento->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $departamento;

		// Call Recordset Selecting event
		$departamento->Recordset_Selecting($departamento->CurrentFilter);

		// Load List page SQL
		$sSql = $departamento->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$departamento->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $departamento;
		$sFilter = $departamento->KeyFilter();

		// Call Row Selecting event
		$departamento->Row_Selecting($sFilter);

		// Load SQL based on filter
		$departamento->CurrentFilter = $sFilter;
		$sSql = $departamento->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$departamento->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $departamento;
		$departamento->dep_pai_cod->setDbValue($rs->fields('dep_pai_cod'));
		$departamento->dep_cod->setDbValue($rs->fields('dep_cod'));
		$departamento->dep_nom->setDbValue($rs->fields('dep_nom'));
		$departamento->dep_abr->setDbValue($rs->fields('dep_abr'));
		$departamento->dep_pob->setDbValue($rs->fields('dep_pob'));
		$departamento->dep_hom->setDbValue($rs->fields('dep_hom'));
		$departamento->dep_muj->setDbValue($rs->fields('dep_muj'));
		$departamento->dep_viv->setDbValue($rs->fields('dep_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $departamento;

		// Initialize URLs
		$this->ViewUrl = $departamento->ViewUrl();
		$this->EditUrl = $departamento->EditUrl();
		$this->InlineEditUrl = $departamento->InlineEditUrl();
		$this->CopyUrl = $departamento->CopyUrl();
		$this->InlineCopyUrl = $departamento->InlineCopyUrl();
		$this->DeleteUrl = $departamento->DeleteUrl();

		// Call Row_Rendering event
		$departamento->Row_Rendering();

		// Common render codes for all row types
		// dep_pai_cod

		$departamento->dep_pai_cod->CellCssStyle = ""; $departamento->dep_pai_cod->CellCssClass = "";
		$departamento->dep_pai_cod->CellAttrs = array(); $departamento->dep_pai_cod->ViewAttrs = array(); $departamento->dep_pai_cod->EditAttrs = array();

		// dep_cod
		$departamento->dep_cod->CellCssStyle = ""; $departamento->dep_cod->CellCssClass = "";
		$departamento->dep_cod->CellAttrs = array(); $departamento->dep_cod->ViewAttrs = array(); $departamento->dep_cod->EditAttrs = array();

		// dep_nom
		$departamento->dep_nom->CellCssStyle = ""; $departamento->dep_nom->CellCssClass = "";
		$departamento->dep_nom->CellAttrs = array(); $departamento->dep_nom->ViewAttrs = array(); $departamento->dep_nom->EditAttrs = array();

		// dep_abr
		$departamento->dep_abr->CellCssStyle = ""; $departamento->dep_abr->CellCssClass = "";
		$departamento->dep_abr->CellAttrs = array(); $departamento->dep_abr->ViewAttrs = array(); $departamento->dep_abr->EditAttrs = array();

		// dep_pob
		$departamento->dep_pob->CellCssStyle = ""; $departamento->dep_pob->CellCssClass = "";
		$departamento->dep_pob->CellAttrs = array(); $departamento->dep_pob->ViewAttrs = array(); $departamento->dep_pob->EditAttrs = array();

		// dep_hom
		$departamento->dep_hom->CellCssStyle = ""; $departamento->dep_hom->CellCssClass = "";
		$departamento->dep_hom->CellAttrs = array(); $departamento->dep_hom->ViewAttrs = array(); $departamento->dep_hom->EditAttrs = array();

		// dep_muj
		$departamento->dep_muj->CellCssStyle = ""; $departamento->dep_muj->CellCssClass = "";
		$departamento->dep_muj->CellAttrs = array(); $departamento->dep_muj->ViewAttrs = array(); $departamento->dep_muj->EditAttrs = array();

		// dep_viv
		$departamento->dep_viv->CellCssStyle = ""; $departamento->dep_viv->CellCssClass = "";
		$departamento->dep_viv->CellAttrs = array(); $departamento->dep_viv->ViewAttrs = array(); $departamento->dep_viv->EditAttrs = array();
		if ($departamento->RowType == EW_ROWTYPE_VIEW) { // View row

			// dep_pai_cod
			if (strval($departamento->dep_pai_cod->CurrentValue) <> "") {
				$sFilterWrk = "`pai_cod` = " . ew_AdjustSql($departamento->dep_pai_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `pai_nom` FROM `pais`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$departamento->dep_pai_cod->ViewValue = $rswrk->fields('pai_nom');
					$rswrk->Close();
				} else {
					$departamento->dep_pai_cod->ViewValue = $departamento->dep_pai_cod->CurrentValue;
				}
			} else {
				$departamento->dep_pai_cod->ViewValue = NULL;
			}
			$departamento->dep_pai_cod->CssStyle = "";
			$departamento->dep_pai_cod->CssClass = "";
			$departamento->dep_pai_cod->ViewCustomAttributes = "";

			// dep_cod
			$departamento->dep_cod->ViewValue = $departamento->dep_cod->CurrentValue;
			$departamento->dep_cod->CssStyle = "";
			$departamento->dep_cod->CssClass = "";
			$departamento->dep_cod->ViewCustomAttributes = "";

			// dep_nom
			$departamento->dep_nom->ViewValue = $departamento->dep_nom->CurrentValue;
			$departamento->dep_nom->CssStyle = "";
			$departamento->dep_nom->CssClass = "";
			$departamento->dep_nom->ViewCustomAttributes = "";

			// dep_abr
			$departamento->dep_abr->ViewValue = $departamento->dep_abr->CurrentValue;
			$departamento->dep_abr->CssStyle = "";
			$departamento->dep_abr->CssClass = "";
			$departamento->dep_abr->ViewCustomAttributes = "";

			// dep_pob
			$departamento->dep_pob->ViewValue = $departamento->dep_pob->CurrentValue;
			$departamento->dep_pob->CssStyle = "";
			$departamento->dep_pob->CssClass = "";
			$departamento->dep_pob->ViewCustomAttributes = "";

			// dep_hom
			$departamento->dep_hom->ViewValue = $departamento->dep_hom->CurrentValue;
			$departamento->dep_hom->CssStyle = "";
			$departamento->dep_hom->CssClass = "";
			$departamento->dep_hom->ViewCustomAttributes = "";

			// dep_muj
			$departamento->dep_muj->ViewValue = $departamento->dep_muj->CurrentValue;
			$departamento->dep_muj->CssStyle = "";
			$departamento->dep_muj->CssClass = "";
			$departamento->dep_muj->ViewCustomAttributes = "";

			// dep_viv
			$departamento->dep_viv->ViewValue = $departamento->dep_viv->CurrentValue;
			$departamento->dep_viv->CssStyle = "";
			$departamento->dep_viv->CssClass = "";
			$departamento->dep_viv->ViewCustomAttributes = "";

			// dep_pai_cod
			$departamento->dep_pai_cod->HrefValue = "";
			$departamento->dep_pai_cod->TooltipValue = "";

			// dep_cod
			$departamento->dep_cod->HrefValue = "";
			$departamento->dep_cod->TooltipValue = "";

			// dep_nom
			$departamento->dep_nom->HrefValue = "";
			$departamento->dep_nom->TooltipValue = "";

			// dep_abr
			$departamento->dep_abr->HrefValue = "";
			$departamento->dep_abr->TooltipValue = "";

			// dep_pob
			$departamento->dep_pob->HrefValue = "";
			$departamento->dep_pob->TooltipValue = "";

			// dep_hom
			$departamento->dep_hom->HrefValue = "";
			$departamento->dep_hom->TooltipValue = "";

			// dep_muj
			$departamento->dep_muj->HrefValue = "";
			$departamento->dep_muj->TooltipValue = "";

			// dep_viv
			$departamento->dep_viv->HrefValue = "";
			$departamento->dep_viv->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($departamento->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$departamento->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $departamento;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $departamento->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($departamento->ExportAll) {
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
		if ($departamento->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($departamento, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($departamento->dep_pai_cod);
				$ExportDoc->ExportCaption($departamento->dep_cod);
				$ExportDoc->ExportCaption($departamento->dep_nom);
				$ExportDoc->ExportCaption($departamento->dep_abr);
				$ExportDoc->ExportCaption($departamento->dep_pob);
				$ExportDoc->ExportCaption($departamento->dep_hom);
				$ExportDoc->ExportCaption($departamento->dep_muj);
				$ExportDoc->ExportCaption($departamento->dep_viv);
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
				$departamento->CssClass = "";
				$departamento->CssStyle = "";
				$departamento->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($departamento->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('dep_pai_cod', $departamento->dep_pai_cod->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_cod', $departamento->dep_cod->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_nom', $departamento->dep_nom->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_abr', $departamento->dep_abr->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_pob', $departamento->dep_pob->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_hom', $departamento->dep_hom->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_muj', $departamento->dep_muj->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
					$XmlDoc->AddField('dep_viv', $departamento->dep_viv->ExportValue($departamento->Export, $departamento->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($departamento->dep_pai_cod);
					$ExportDoc->ExportField($departamento->dep_cod);
					$ExportDoc->ExportField($departamento->dep_nom);
					$ExportDoc->ExportField($departamento->dep_abr);
					$ExportDoc->ExportField($departamento->dep_pob);
					$ExportDoc->ExportField($departamento->dep_hom);
					$ExportDoc->ExportField($departamento->dep_muj);
					$ExportDoc->ExportField($departamento->dep_viv);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($departamento->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($departamento->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($departamento->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($departamento->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($departamento->ExportReturnUrl());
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
