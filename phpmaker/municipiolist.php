<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "municipioinfo.php" ?>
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
$municipio_list = new cmunicipio_list();
$Page =& $municipio_list;

// Page init
$municipio_list->Page_Init();

// Page main
$municipio_list->Page_Main();
?>
<?php include "header.php" ?>
<?php if ($municipio->Export == "") { ?>
<script type="text/javascript">
<!--

// Create page object
var municipio_list = new ew_Page("municipio_list");

// page properties
municipio_list.PageID = "list"; // page ID
municipio_list.FormID = "fmunicipiolist"; // form ID
var EW_PAGE_ID = municipio_list.PageID; // for backward compatibility

// extend page with Form_CustomValidate function
municipio_list.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
municipio_list.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
municipio_list.ValidateRequired = false; // no JavaScript validation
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
<?php if ($municipio->Export == "") { ?>
<?php } ?>
<?php
	$bSelectLimit = EW_SELECT_LIMIT;
	if ($bSelectLimit) {
		$municipio_list->lTotalRecs = $municipio->SelectRecordCount();
	} else {
		if ($rs = $municipio_list->LoadRecordset())
			$municipio_list->lTotalRecs = $rs->RecordCount();
	}
	$municipio_list->lStartRec = 1;
	if ($municipio_list->lDisplayRecs <= 0 || ($municipio->Export <> "" && $municipio->ExportAll)) // Display all records
		$municipio_list->lDisplayRecs = $municipio_list->lTotalRecs;
	if (!($municipio->Export <> "" && $municipio->ExportAll))
		$municipio_list->SetUpStartRec(); // Set up start record position
	if ($bSelectLimit)
		$rs = $municipio_list->LoadRecordset($municipio_list->lStartRec-1, $municipio_list->lDisplayRecs);
?>
<p><span class="phpmaker" style="white-space: nowrap;"><?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $municipio->TableCaption() ?>
<?php if ($municipio->Export == "" && $municipio->CurrentAction == "") { ?>
&nbsp;&nbsp;<a href="<?php echo $municipio_list->ExportPrintUrl ?>"><?php echo $Language->Phrase("PrinterFriendly") ?></a>
&nbsp;&nbsp;<a href="<?php echo $municipio_list->ExportHtmlUrl ?>"><?php echo $Language->Phrase("ExportToHtml") ?></a>
&nbsp;&nbsp;<a href="<?php echo $municipio_list->ExportExcelUrl ?>"><?php echo $Language->Phrase("ExportToExcel") ?></a>
&nbsp;&nbsp;<a href="<?php echo $municipio_list->ExportWordUrl ?>"><?php echo $Language->Phrase("ExportToWord") ?></a>
<?php } ?>
</span></p>
<?php if ($municipio->Export == "" && $municipio->CurrentAction == "") { ?>
<a href="javascript:ew_ToggleSearchPanel(municipio_list);" style="text-decoration: none;"><img id="municipio_list_SearchImage" src="images/collapse.gif" alt="" width="9" height="9" border="0"></a><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("Search") ?></span><br>
<div id="municipio_list_SearchPanel">
<form name="fmunicipiolistsrch" id="fmunicipiolistsrch" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<input type="hidden" id="t" name="t" value="municipio">
<table class="ewBasicSearch">
	<tr>
		<td><span class="phpmaker">
			<input type="text" name="<?php echo EW_TABLE_BASIC_SEARCH ?>" id="<?php echo EW_TABLE_BASIC_SEARCH ?>" size="20" value="<?php echo ew_HtmlEncode($municipio->getSessionBasicSearchKeyword()) ?>">
			<input type="Submit" name="Submit" id="Submit" value="<?php echo ew_BtnCaption($Language->Phrase("QuickSearchBtn")) ?>">&nbsp;
			<a href="<?php echo $municipio_list->PageUrl() ?>cmd=reset"><?php echo $Language->Phrase("ShowAll") ?></a>&nbsp;
		</span></td>
	</tr>
	<tr>
	<td><span class="phpmaker"><label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value=""<?php if ($municipio->getSessionBasicSearchType() == "") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("ExactPhrase") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="AND"<?php if ($municipio->getSessionBasicSearchType() == "AND") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AllWord") ?></label>&nbsp;&nbsp;<label><input type="radio" name="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" id="<?php echo EW_TABLE_BASIC_SEARCH_TYPE ?>" value="OR"<?php if ($municipio->getSessionBasicSearchType() == "OR") { ?> checked="checked"<?php } ?>><?php echo $Language->Phrase("AnyWord") ?></label></span></td>
	</tr>
</table>
</form>
</div>
<?php } ?>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$municipio_list->ShowMessage();
?>
<br>
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<form name="fmunicipiolist" id="fmunicipiolist" class="ewForm" action="" method="post">
<div id="gmp_municipio" class="ewGridMiddlePanel">
<?php if ($municipio_list->lTotalRecs > 0) { ?>
<table cellspacing="0" rowhighlightclass="ewTableHighlightRow" rowselectclass="ewTableSelectRow" roweditclass="ewTableEditRow" class="ewTable ewTableSeparate">
<?php echo $municipio->TableCustomInnerHtml ?>
<thead><!-- Table header -->
	<tr class="ewTableHeader">
<?php

// Render list options
$municipio_list->RenderListOptions();

// Render list options (header, left)
$municipio_list->ListOptions->Render("header", "left");
?>
<?php if ($municipio->mun_dep_cod->Visible) { // mun_dep_cod ?>
	<?php if ($municipio->SortUrl($municipio->mun_dep_cod) == "") { ?>
		<td><?php echo $municipio->mun_dep_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $municipio->SortUrl($municipio->mun_dep_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $municipio->mun_dep_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($municipio->mun_dep_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($municipio->mun_dep_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($municipio->mun_prv_cod->Visible) { // mun_prv_cod ?>
	<?php if ($municipio->SortUrl($municipio->mun_prv_cod) == "") { ?>
		<td><?php echo $municipio->mun_prv_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $municipio->SortUrl($municipio->mun_prv_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $municipio->mun_prv_cod->FldCaption() ?></td><td style="width: 10px;"><?php if ($municipio->mun_prv_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($municipio->mun_prv_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($municipio->mun_cod->Visible) { // mun_cod ?>
	<?php if ($municipio->SortUrl($municipio->mun_cod) == "") { ?>
		<td><?php echo $municipio->mun_cod->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $municipio->SortUrl($municipio->mun_cod) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $municipio->mun_cod->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($municipio->mun_cod->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($municipio->mun_cod->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($municipio->mun_nom->Visible) { // mun_nom ?>
	<?php if ($municipio->SortUrl($municipio->mun_nom) == "") { ?>
		<td><?php echo $municipio->mun_nom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $municipio->SortUrl($municipio->mun_nom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $municipio->mun_nom->FldCaption() ?><?php echo $Language->Phrase("SrchLegend") ?></td><td style="width: 10px;"><?php if ($municipio->mun_nom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($municipio->mun_nom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($municipio->mun_pob->Visible) { // mun_pob ?>
	<?php if ($municipio->SortUrl($municipio->mun_pob) == "") { ?>
		<td><?php echo $municipio->mun_pob->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $municipio->SortUrl($municipio->mun_pob) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $municipio->mun_pob->FldCaption() ?></td><td style="width: 10px;"><?php if ($municipio->mun_pob->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($municipio->mun_pob->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($municipio->mun_hom->Visible) { // mun_hom ?>
	<?php if ($municipio->SortUrl($municipio->mun_hom) == "") { ?>
		<td><?php echo $municipio->mun_hom->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $municipio->SortUrl($municipio->mun_hom) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $municipio->mun_hom->FldCaption() ?></td><td style="width: 10px;"><?php if ($municipio->mun_hom->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($municipio->mun_hom->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($municipio->mun_muj->Visible) { // mun_muj ?>
	<?php if ($municipio->SortUrl($municipio->mun_muj) == "") { ?>
		<td><?php echo $municipio->mun_muj->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $municipio->SortUrl($municipio->mun_muj) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $municipio->mun_muj->FldCaption() ?></td><td style="width: 10px;"><?php if ($municipio->mun_muj->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($municipio->mun_muj->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php if ($municipio->mun_viv->Visible) { // mun_viv ?>
	<?php if ($municipio->SortUrl($municipio->mun_viv) == "") { ?>
		<td><?php echo $municipio->mun_viv->FldCaption() ?></td>
	<?php } else { ?>
		<td><div class="ewPointer" onmousedown="ew_Sort(event,'<?php echo $municipio->SortUrl($municipio->mun_viv) ?>',1);">
			<table cellspacing="0" class="ewTableHeaderBtn"><thead><tr><td><?php echo $municipio->mun_viv->FldCaption() ?></td><td style="width: 10px;"><?php if ($municipio->mun_viv->getSort() == "ASC") { ?><img src="images/sortup.gif" width="10" height="9" border="0"><?php } elseif ($municipio->mun_viv->getSort() == "DESC") { ?><img src="images/sortdown.gif" width="10" height="9" border="0"><?php } ?></td></tr></thead></table>
		</div></td>		
	<?php } ?>
<?php } ?>		
<?php

// Render list options (header, right)
$municipio_list->ListOptions->Render("header", "right");
?>
	</tr>
</thead>
<?php
if ($municipio->ExportAll && $municipio->Export <> "") {
	$municipio_list->lStopRec = $municipio_list->lTotalRecs;
} else {
	$municipio_list->lStopRec = $municipio_list->lStartRec + $municipio_list->lDisplayRecs - 1; // Set the last record to display
}
$municipio_list->lRecCount = $municipio_list->lStartRec - 1;
if ($rs && !$rs->EOF) {
	$rs->MoveFirst();
	if (!$bSelectLimit && $municipio_list->lStartRec > 1)
		$rs->Move($municipio_list->lStartRec - 1);
}

// Initialize aggregate
$municipio->RowType = EW_ROWTYPE_AGGREGATEINIT;
$municipio_list->RenderRow();
$municipio_list->lRowCnt = 0;
while (($municipio->CurrentAction == "gridadd" || !$rs->EOF) &&
	$municipio_list->lRecCount < $municipio_list->lStopRec) {
	$municipio_list->lRecCount++;
	if (intval($municipio_list->lRecCount) >= intval($municipio_list->lStartRec)) {
		$municipio_list->lRowCnt++;

	// Init row class and style
	$municipio->CssClass = "";
	$municipio->CssStyle = "";
	$municipio->RowAttrs = array('onmouseover'=>'ew_MouseOver(event, this);', 'onmouseout'=>'ew_MouseOut(event, this);', 'onclick'=>'ew_Click(event, this);');
	if ($municipio->CurrentAction == "gridadd") {
		$municipio_list->LoadDefaultValues(); // Load default values
	} else {
		$municipio_list->LoadRowValues($rs); // Load row values
	}
	$municipio->RowType = EW_ROWTYPE_VIEW; // Render view

	// Render row
	$municipio_list->RenderRow();

	// Render list options
	$municipio_list->RenderListOptions();
?>
	<tr<?php echo $municipio->RowAttributes() ?>>
<?php

// Render list options (body, left)
$municipio_list->ListOptions->Render("body", "left");
?>
	<?php if ($municipio->mun_dep_cod->Visible) { // mun_dep_cod ?>
		<td<?php echo $municipio->mun_dep_cod->CellAttributes() ?>>
<div<?php echo $municipio->mun_dep_cod->ViewAttributes() ?>><?php echo $municipio->mun_dep_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($municipio->mun_prv_cod->Visible) { // mun_prv_cod ?>
		<td<?php echo $municipio->mun_prv_cod->CellAttributes() ?>>
<div<?php echo $municipio->mun_prv_cod->ViewAttributes() ?>><?php echo $municipio->mun_prv_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($municipio->mun_cod->Visible) { // mun_cod ?>
		<td<?php echo $municipio->mun_cod->CellAttributes() ?>>
<div<?php echo $municipio->mun_cod->ViewAttributes() ?>><?php echo $municipio->mun_cod->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($municipio->mun_nom->Visible) { // mun_nom ?>
		<td<?php echo $municipio->mun_nom->CellAttributes() ?>>
<div<?php echo $municipio->mun_nom->ViewAttributes() ?>><?php echo $municipio->mun_nom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($municipio->mun_pob->Visible) { // mun_pob ?>
		<td<?php echo $municipio->mun_pob->CellAttributes() ?>>
<div<?php echo $municipio->mun_pob->ViewAttributes() ?>><?php echo $municipio->mun_pob->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($municipio->mun_hom->Visible) { // mun_hom ?>
		<td<?php echo $municipio->mun_hom->CellAttributes() ?>>
<div<?php echo $municipio->mun_hom->ViewAttributes() ?>><?php echo $municipio->mun_hom->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($municipio->mun_muj->Visible) { // mun_muj ?>
		<td<?php echo $municipio->mun_muj->CellAttributes() ?>>
<div<?php echo $municipio->mun_muj->ViewAttributes() ?>><?php echo $municipio->mun_muj->ListViewValue() ?></div>
</td>
	<?php } ?>
	<?php if ($municipio->mun_viv->Visible) { // mun_viv ?>
		<td<?php echo $municipio->mun_viv->CellAttributes() ?>>
<div<?php echo $municipio->mun_viv->ViewAttributes() ?>><?php echo $municipio->mun_viv->ListViewValue() ?></div>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$municipio_list->ListOptions->Render("body", "right");
?>
	</tr>
<?php
	}
	if ($municipio->CurrentAction <> "gridadd")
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
<?php if ($municipio->Export == "") { ?>
<div class="ewGridLowerPanel">
<?php if ($municipio->CurrentAction <> "gridadd" && $municipio->CurrentAction <> "gridedit") { ?>
<form name="ewpagerform" id="ewpagerform" class="ewForm" action="<?php echo ew_CurrentPage() ?>">
<table border="0" cellspacing="0" cellpadding="0" class="ewPager">
	<tr>
		<td nowrap>
<?php if (!isset($municipio_list->Pager)) $municipio_list->Pager = new cPrevNextPager($municipio_list->lStartRec, $municipio_list->lDisplayRecs, $municipio_list->lTotalRecs) ?>
<?php if ($municipio_list->Pager->RecordCount > 0) { ?>
	<table border="0" cellspacing="0" cellpadding="0"><tr><td><span class="phpmaker"><?php echo $Language->Phrase("Page") ?>&nbsp;</span></td>
<!--first page button-->
	<?php if ($municipio_list->Pager->FirstButton->Enabled) { ?>
	<td><a href="<?php echo $municipio_list->PageUrl() ?>start=<?php echo $municipio_list->Pager->FirstButton->Start ?>"><img src="images/first.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/firstdisab.gif" alt="<?php echo $Language->Phrase("PagerFirst") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--previous page button-->
	<?php if ($municipio_list->Pager->PrevButton->Enabled) { ?>
	<td><a href="<?php echo $municipio_list->PageUrl() ?>start=<?php echo $municipio_list->Pager->PrevButton->Start ?>"><img src="images/prev.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></a></td>
	<?php } else { ?>
	<td><img src="images/prevdisab.gif" alt="<?php echo $Language->Phrase("PagerPrevious") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--current page number-->
	<td><input type="text" name="<?php echo EW_TABLE_PAGE_NO ?>" id="<?php echo EW_TABLE_PAGE_NO ?>" value="<?php echo $municipio_list->Pager->CurrentPage ?>" size="4"></td>
<!--next page button-->
	<?php if ($municipio_list->Pager->NextButton->Enabled) { ?>
	<td><a href="<?php echo $municipio_list->PageUrl() ?>start=<?php echo $municipio_list->Pager->NextButton->Start ?>"><img src="images/next.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/nextdisab.gif" alt="<?php echo $Language->Phrase("PagerNext") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
<!--last page button-->
	<?php if ($municipio_list->Pager->LastButton->Enabled) { ?>
	<td><a href="<?php echo $municipio_list->PageUrl() ?>start=<?php echo $municipio_list->Pager->LastButton->Start ?>"><img src="images/last.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></a></td>	
	<?php } else { ?>
	<td><img src="images/lastdisab.gif" alt="<?php echo $Language->Phrase("PagerLast") ?>" width="16" height="16" border="0"></td>
	<?php } ?>
	<td><span class="phpmaker">&nbsp;<?php echo $Language->Phrase("of") ?>&nbsp;<?php echo $municipio_list->Pager->PageCount ?></span></td>
	</tr></table>
	</td>	
	<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
	<td>
	<span class="phpmaker"><?php echo $Language->Phrase("Record") ?>&nbsp;<?php echo $municipio_list->Pager->FromIndex ?>&nbsp;<?php echo $Language->Phrase("To") ?>&nbsp;<?php echo $municipio_list->Pager->ToIndex ?>&nbsp;<?php echo $Language->Phrase("Of") ?>&nbsp;<?php echo $municipio_list->Pager->RecordCount ?></span>
<?php } else { ?>
	<?php if ($municipio_list->sSrchWhere == "0=101") { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("EnterSearchCriteria") ?></span>
	<?php } else { ?>
	<span class="phpmaker"><?php echo $Language->Phrase("NoRecord") ?></span>
	<?php } ?>
<?php } ?>
		</td>
<?php if ($municipio_list->lTotalRecs > 0) { ?>
		<td>&nbsp;&nbsp;&nbsp;&nbsp;</td>
		<td><table border="0" cellspacing="0" cellpadding="0"><tr><td><?php echo $Language->Phrase("RecordsPerPage") ?>&nbsp;</td><td>
<input type="hidden" id="t" name="t" value="municipio">
<select name="<?php echo EW_TABLE_REC_PER_PAGE ?>" id="<?php echo EW_TABLE_REC_PER_PAGE ?>" onchange="this.form.submit();" class="phpmaker">
<option value="10"<?php if ($municipio_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="10"<?php if ($municipio_list->lDisplayRecs == 10) { ?> selected="selected"<?php } ?>>10</option>
<option value="20"<?php if ($municipio_list->lDisplayRecs == 20) { ?> selected="selected"<?php } ?>>20</option>
<option value="ALL"<?php if ($municipio->getRecordsPerPage() == -1) { ?> selected="selected"<?php } ?>><?php echo $Language->Phrase("AllRecords") ?></option>
</select></td></tr></table>
		</td>
<?php } ?>
	</tr>
</table>
</form>
<?php } ?>
<?php //if ($municipio_list->lTotalRecs > 0) { ?>
<span class="phpmaker">
<a href="<?php echo $municipio_list->AddUrl ?>"><?php echo $Language->Phrase("AddLink") ?></a>&nbsp;&nbsp;
</span>
<?php //} ?>
</div>
<?php } ?>
</td></tr></table>
<?php if ($municipio->Export == "" && $municipio->CurrentAction == "") { ?>
<?php } ?>
<?php if ($municipio->Export == "") { ?>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php } ?>
<?php include "footer.php" ?>
<?php
$municipio_list->Page_Terminate();
?>
<?php

//
// Page class
//
class cmunicipio_list {

	// Page ID
	var $PageID = 'list';

	// Table name
	var $TableName = 'municipio';

	// Page object name
	var $PageObjName = 'municipio_list';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $municipio;
		if ($municipio->UseTokenInUrl) $PageUrl .= "t=" . $municipio->TableVar . "&"; // Add page token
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
		global $objForm, $municipio;
		if ($municipio->UseTokenInUrl) {
			if ($objForm)
				return ($municipio->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($municipio->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cmunicipio_list() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (municipio)
		$GLOBALS["municipio"] = new cmunicipio();

		// Initialize URLs
		$this->ExportPrintUrl = $this->PageUrl() . "export=print";
		$this->ExportExcelUrl = $this->PageUrl() . "export=excel";
		$this->ExportWordUrl = $this->PageUrl() . "export=word";
		$this->ExportHtmlUrl = $this->PageUrl() . "export=html";
		$this->ExportXmlUrl = $this->PageUrl() . "export=xml";
		$this->ExportCsvUrl = $this->PageUrl() . "export=csv";
		$this->AddUrl = $GLOBALS["municipio"]->AddUrl();
		$this->InlineAddUrl = $this->PageUrl() . "a=add";
		$this->GridAddUrl = $this->PageUrl() . "a=gridadd";
		$this->GridEditUrl = $this->PageUrl() . "a=gridedit";
		$this->MultiDeleteUrl = "municipiodelete.php";
		$this->MultiUpdateUrl = "municipioupdate.php";

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'list', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'municipio', TRUE);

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
		global $municipio;

		// Get export parameters
		if (@$_GET["export"] <> "") {
			$municipio->Export = $_GET["export"];
		} elseif (ew_IsHttpPost()) {
			if (@$_POST["exporttype"] <> "")
				$municipio->Export = $_POST["exporttype"];
		} else {
			$municipio->setExportReturnUrl(ew_CurrentUrl());
		}
		$gsExport = $municipio->Export; // Get export parameter, used in header
		$gsExportFile = $municipio->TableVar; // Get export file, used in header
		if ($municipio->Export == "excel") {
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename=' . $gsExportFile .'.xls');
		}
		if ($municipio->Export == "word") {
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
		global $objForm, $Language, $gsSearchError, $Security, $municipio;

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
			$municipio->Recordset_SearchValidated();

			// Set up sorting order
			$this->SetUpSortOrder();

			// Get basic search criteria
			if ($gsSearchError == "")
				$sSrchBasic = $this->BasicSearchWhere();
		}

		// Restore display records
		if ($municipio->getRecordsPerPage() <> "") {
			$this->lDisplayRecs = $municipio->getRecordsPerPage(); // Restore from Session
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
		$municipio->Recordset_Searching($this->sSrchWhere);

		// Save search criteria
		if ($this->sSrchWhere <> "") {
			if ($sSrchBasic == "")
				$this->ResetBasicSearchParms();
			$municipio->setSearchWhere($this->sSrchWhere); // Save to Session
			if (!$this->RestoreSearch) {
				$this->lStartRec = 1; // Reset start record counter
				$municipio->setStartRecordNumber($this->lStartRec);
			}
		} else {
			$this->sSrchWhere = $municipio->getSearchWhere();
		}

		// Build filter
		$sFilter = "";
		if ($this->sDbDetailFilter <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (" . $this->sDbDetailFilter . ")" : $this->sDbDetailFilter;
		if ($this->sSrchWhere <> "")
			$sFilter = ($sFilter <> "") ? "(" . $sFilter . ") AND (". $this->sSrchWhere . ")" : $this->sSrchWhere;

		// Set up filter in session
		$municipio->setSessionWhere($sFilter);
		$municipio->CurrentFilter = "";

		// Export data only
		if (in_array($municipio->Export, array("html","word","excel","xml","csv","email"))) {
			$this->ExportData();
			if ($municipio->Export <> "email")
				$this->Page_Terminate(); // Terminate response
			exit();
		}
	}

	// Set up number of records displayed per page
	function SetUpDisplayRecs() {
		global $municipio;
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
			$municipio->setRecordsPerPage($this->lDisplayRecs); // Save to Session

			// Reset start position
			$this->lStartRec = 1;
			$municipio->setStartRecordNumber($this->lStartRec);
		}
	}

	// Return basic search SQL
	function BasicSearchSQL($Keyword) {
		global $municipio;
		$sKeyword = ew_AdjustSql($Keyword);
		$sWhere = "";
		$this->BuildBasicSearchSQL($sWhere, $municipio->mun_prv_cod, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $municipio->mun_cod, $Keyword);
		$this->BuildBasicSearchSQL($sWhere, $municipio->mun_nom, $Keyword);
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
		global $Security, $municipio;
		$sSearchStr = "";
		$sSearchKeyword = $municipio->BasicSearchKeyword;
		$sSearchType = $municipio->BasicSearchType;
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
			$municipio->setSessionBasicSearchKeyword($sSearchKeyword);
			$municipio->setSessionBasicSearchType($sSearchType);
		}
		return $sSearchStr;
	}

	// Clear all search parameters
	function ResetSearchParms() {
		global $municipio;

		// Clear search WHERE clause
		$this->sSrchWhere = "";
		$municipio->setSearchWhere($this->sSrchWhere);

		// Clear basic search parameters
		$this->ResetBasicSearchParms();
	}

	// Clear all basic search parameters
	function ResetBasicSearchParms() {
		global $municipio;
		$municipio->setSessionBasicSearchKeyword("");
		$municipio->setSessionBasicSearchType("");
	}

	// Restore all search parameters
	function RestoreSearchParms() {
		global $municipio;
		$bRestore = TRUE;
		if (@$_GET[EW_TABLE_BASIC_SEARCH] <> "") $bRestore = FALSE;
		$this->RestoreSearch = $bRestore;
		if ($bRestore) {

			// Restore basic search values
			$municipio->BasicSearchKeyword = $municipio->getSessionBasicSearchKeyword();
			$municipio->BasicSearchType = $municipio->getSessionBasicSearchType();
		}
	}

	// Set up sort parameters
	function SetUpSortOrder() {
		global $municipio;

		// Check for "order" parameter
		if (@$_GET["order"] <> "") {
			$municipio->CurrentOrder = ew_StripSlashes(@$_GET["order"]);
			$municipio->CurrentOrderType = @$_GET["ordertype"];
			$municipio->UpdateSort($municipio->mun_dep_cod); // mun_dep_cod
			$municipio->UpdateSort($municipio->mun_prv_cod); // mun_prv_cod
			$municipio->UpdateSort($municipio->mun_cod); // mun_cod
			$municipio->UpdateSort($municipio->mun_nom); // mun_nom
			$municipio->UpdateSort($municipio->mun_pob); // mun_pob
			$municipio->UpdateSort($municipio->mun_hom); // mun_hom
			$municipio->UpdateSort($municipio->mun_muj); // mun_muj
			$municipio->UpdateSort($municipio->mun_viv); // mun_viv
			$municipio->setStartRecordNumber(1); // Reset start position
		}
	}

	// Load sort order parameters
	function LoadSortOrder() {
		global $municipio;
		$sOrderBy = $municipio->getSessionOrderBy(); // Get ORDER BY from Session
		if ($sOrderBy == "") {
			if ($municipio->SqlOrderBy() <> "") {
				$sOrderBy = $municipio->SqlOrderBy();
				$municipio->setSessionOrderBy($sOrderBy);
			}
		}
	}

	// Reset command
	// cmd=reset (Reset search parameters)
	// cmd=resetall (Reset search and master/detail parameters)
	// cmd=resetsort (Reset sort parameters)
	function ResetCmd() {
		global $municipio;

		// Get reset command
		if (@$_GET["cmd"] <> "") {
			$sCmd = $_GET["cmd"];

			// Reset search criteria
			if (strtolower($sCmd) == "reset" || strtolower($sCmd) == "resetall")
				$this->ResetSearchParms();

			// Reset sorting order
			if (strtolower($sCmd) == "resetsort") {
				$sOrderBy = "";
				$municipio->setSessionOrderBy($sOrderBy);
				$municipio->mun_dep_cod->setSort("");
				$municipio->mun_prv_cod->setSort("");
				$municipio->mun_cod->setSort("");
				$municipio->mun_nom->setSort("");
				$municipio->mun_pob->setSort("");
				$municipio->mun_hom->setSort("");
				$municipio->mun_muj->setSort("");
				$municipio->mun_viv->setSort("");
			}

			// Reset start position
			$this->lStartRec = 1;
			$municipio->setStartRecordNumber($this->lStartRec);
		}
	}

	// Set up list options
	function SetupListOptions() {
		global $Security, $municipio;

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
		if ($municipio->Export <> "" ||
			$municipio->CurrentAction == "gridadd" ||
			$municipio->CurrentAction == "gridedit")
			$this->ListOptions->HideAllOptions();
	}

	// Render list options
	function RenderListOptions() {
		global $Security, $Language, $municipio;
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
		global $Security, $Language, $municipio;
	}

	// Set up starting record parameters
	function SetUpStartRec() {
		global $municipio;
		if ($this->lDisplayRecs == 0)
			return;
		if ($this->IsPageRequest()) { // Validate request
			if (@$_GET[EW_TABLE_START_REC] <> "") { // Check for "start" parameter
				$this->lStartRec = $_GET[EW_TABLE_START_REC];
				$municipio->setStartRecordNumber($this->lStartRec);
			} elseif (@$_GET[EW_TABLE_PAGE_NO] <> "") {
				$this->nPageNo = $_GET[EW_TABLE_PAGE_NO];
				if (is_numeric($this->nPageNo)) {
					$this->lStartRec = ($this->nPageNo-1)*$this->lDisplayRecs+1;
					if ($this->lStartRec <= 0) {
						$this->lStartRec = 1;
					} elseif ($this->lStartRec >= intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1) {
						$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1;
					}
					$municipio->setStartRecordNumber($this->lStartRec);
				}
			}
		}
		$this->lStartRec = $municipio->getStartRecordNumber();

		// Check if correct start record counter
		if (!is_numeric($this->lStartRec) || $this->lStartRec == "") { // Avoid invalid start record counter
			$this->lStartRec = 1; // Reset start record counter
			$municipio->setStartRecordNumber($this->lStartRec);
		} elseif (intval($this->lStartRec) > intval($this->lTotalRecs)) { // Avoid starting record > total records
			$this->lStartRec = intval(($this->lTotalRecs-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to last page first record
			$municipio->setStartRecordNumber($this->lStartRec);
		} elseif (($this->lStartRec-1) % $this->lDisplayRecs <> 0) {
			$this->lStartRec = intval(($this->lStartRec-1)/$this->lDisplayRecs)*$this->lDisplayRecs+1; // Point to page boundary
			$municipio->setStartRecordNumber($this->lStartRec);
		}
	}

	// Load basic search values
	function LoadBasicSearchValues() {
		global $municipio;
		$municipio->BasicSearchKeyword = @$_GET[EW_TABLE_BASIC_SEARCH];
		$municipio->BasicSearchType = @$_GET[EW_TABLE_BASIC_SEARCH_TYPE];
	}

	// Load recordset
	function LoadRecordset($offset = -1, $rowcnt = -1) {
		global $conn, $municipio;

		// Call Recordset Selecting event
		$municipio->Recordset_Selecting($municipio->CurrentFilter);

		// Load List page SQL
		$sSql = $municipio->SelectSQL();
		if ($offset > -1 && $rowcnt > -1)
			$sSql .= " LIMIT $offset, $rowcnt";

		// Load recordset
		$rs = ew_LoadRecordset($sSql);

		// Call Recordset Selected event
		$municipio->Recordset_Selected($rs);
		return $rs;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $municipio;
		$sFilter = $municipio->KeyFilter();

		// Call Row Selecting event
		$municipio->Row_Selecting($sFilter);

		// Load SQL based on filter
		$municipio->CurrentFilter = $sFilter;
		$sSql = $municipio->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$municipio->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $municipio;
		$municipio->mun_dep_cod->setDbValue($rs->fields('mun_dep_cod'));
		$municipio->mun_prv_cod->setDbValue($rs->fields('mun_prv_cod'));
		$municipio->mun_cod->setDbValue($rs->fields('mun_cod'));
		$municipio->mun_nom->setDbValue($rs->fields('mun_nom'));
		$municipio->mun_pob->setDbValue($rs->fields('mun_pob'));
		$municipio->mun_hom->setDbValue($rs->fields('mun_hom'));
		$municipio->mun_muj->setDbValue($rs->fields('mun_muj'));
		$municipio->mun_viv->setDbValue($rs->fields('mun_viv'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $municipio;

		// Initialize URLs
		$this->ViewUrl = $municipio->ViewUrl();
		$this->EditUrl = $municipio->EditUrl();
		$this->InlineEditUrl = $municipio->InlineEditUrl();
		$this->CopyUrl = $municipio->CopyUrl();
		$this->InlineCopyUrl = $municipio->InlineCopyUrl();
		$this->DeleteUrl = $municipio->DeleteUrl();

		// Call Row_Rendering event
		$municipio->Row_Rendering();

		// Common render codes for all row types
		// mun_dep_cod

		$municipio->mun_dep_cod->CellCssStyle = ""; $municipio->mun_dep_cod->CellCssClass = "";
		$municipio->mun_dep_cod->CellAttrs = array(); $municipio->mun_dep_cod->ViewAttrs = array(); $municipio->mun_dep_cod->EditAttrs = array();

		// mun_prv_cod
		$municipio->mun_prv_cod->CellCssStyle = ""; $municipio->mun_prv_cod->CellCssClass = "";
		$municipio->mun_prv_cod->CellAttrs = array(); $municipio->mun_prv_cod->ViewAttrs = array(); $municipio->mun_prv_cod->EditAttrs = array();

		// mun_cod
		$municipio->mun_cod->CellCssStyle = ""; $municipio->mun_cod->CellCssClass = "";
		$municipio->mun_cod->CellAttrs = array(); $municipio->mun_cod->ViewAttrs = array(); $municipio->mun_cod->EditAttrs = array();

		// mun_nom
		$municipio->mun_nom->CellCssStyle = ""; $municipio->mun_nom->CellCssClass = "";
		$municipio->mun_nom->CellAttrs = array(); $municipio->mun_nom->ViewAttrs = array(); $municipio->mun_nom->EditAttrs = array();

		// mun_pob
		$municipio->mun_pob->CellCssStyle = ""; $municipio->mun_pob->CellCssClass = "";
		$municipio->mun_pob->CellAttrs = array(); $municipio->mun_pob->ViewAttrs = array(); $municipio->mun_pob->EditAttrs = array();

		// mun_hom
		$municipio->mun_hom->CellCssStyle = ""; $municipio->mun_hom->CellCssClass = "";
		$municipio->mun_hom->CellAttrs = array(); $municipio->mun_hom->ViewAttrs = array(); $municipio->mun_hom->EditAttrs = array();

		// mun_muj
		$municipio->mun_muj->CellCssStyle = ""; $municipio->mun_muj->CellCssClass = "";
		$municipio->mun_muj->CellAttrs = array(); $municipio->mun_muj->ViewAttrs = array(); $municipio->mun_muj->EditAttrs = array();

		// mun_viv
		$municipio->mun_viv->CellCssStyle = ""; $municipio->mun_viv->CellCssClass = "";
		$municipio->mun_viv->CellAttrs = array(); $municipio->mun_viv->ViewAttrs = array(); $municipio->mun_viv->EditAttrs = array();
		if ($municipio->RowType == EW_ROWTYPE_VIEW) { // View row

			// mun_dep_cod
			if (strval($municipio->mun_dep_cod->CurrentValue) <> "") {
				$sFilterWrk = "`dep_cod` = " . ew_AdjustSql($municipio->mun_dep_cod->CurrentValue) . "";
			$sSqlWrk = "SELECT `dep_nom` FROM `departamento`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$municipio->mun_dep_cod->ViewValue = $rswrk->fields('dep_nom');
					$rswrk->Close();
				} else {
					$municipio->mun_dep_cod->ViewValue = $municipio->mun_dep_cod->CurrentValue;
				}
			} else {
				$municipio->mun_dep_cod->ViewValue = NULL;
			}
			$municipio->mun_dep_cod->CssStyle = "";
			$municipio->mun_dep_cod->CssClass = "";
			$municipio->mun_dep_cod->ViewCustomAttributes = "";

			// mun_prv_cod
			if (strval($municipio->mun_prv_cod->CurrentValue) <> "") {
				$sFilterWrk = "`prv_cod` = '" . ew_AdjustSql($municipio->mun_prv_cod->CurrentValue) . "'";
			$sSqlWrk = "SELECT `prv_nom` FROM `provincia`";
			$sWhereWrk = "";
			if ($sFilterWrk <> "") {
				if ($sWhereWrk <> "") $sWhereWrk .= " AND ";
				$sWhereWrk .= "(" . $sFilterWrk . ")";
			}
			if ($sWhereWrk <> "") $sSqlWrk .= " WHERE " . $sWhereWrk;
				$rswrk = $conn->Execute($sSqlWrk);
				if ($rswrk && !$rswrk->EOF) { // Lookup values found
					$municipio->mun_prv_cod->ViewValue = $rswrk->fields('prv_nom');
					$rswrk->Close();
				} else {
					$municipio->mun_prv_cod->ViewValue = $municipio->mun_prv_cod->CurrentValue;
				}
			} else {
				$municipio->mun_prv_cod->ViewValue = NULL;
			}
			$municipio->mun_prv_cod->CssStyle = "";
			$municipio->mun_prv_cod->CssClass = "";
			$municipio->mun_prv_cod->ViewCustomAttributes = "";

			// mun_cod
			$municipio->mun_cod->ViewValue = $municipio->mun_cod->CurrentValue;
			$municipio->mun_cod->CssStyle = "";
			$municipio->mun_cod->CssClass = "";
			$municipio->mun_cod->ViewCustomAttributes = "";

			// mun_nom
			$municipio->mun_nom->ViewValue = $municipio->mun_nom->CurrentValue;
			$municipio->mun_nom->CssStyle = "";
			$municipio->mun_nom->CssClass = "";
			$municipio->mun_nom->ViewCustomAttributes = "";

			// mun_pob
			$municipio->mun_pob->ViewValue = $municipio->mun_pob->CurrentValue;
			$municipio->mun_pob->CssStyle = "";
			$municipio->mun_pob->CssClass = "";
			$municipio->mun_pob->ViewCustomAttributes = "";

			// mun_hom
			$municipio->mun_hom->ViewValue = $municipio->mun_hom->CurrentValue;
			$municipio->mun_hom->CssStyle = "";
			$municipio->mun_hom->CssClass = "";
			$municipio->mun_hom->ViewCustomAttributes = "";

			// mun_muj
			$municipio->mun_muj->ViewValue = $municipio->mun_muj->CurrentValue;
			$municipio->mun_muj->CssStyle = "";
			$municipio->mun_muj->CssClass = "";
			$municipio->mun_muj->ViewCustomAttributes = "";

			// mun_viv
			$municipio->mun_viv->ViewValue = $municipio->mun_viv->CurrentValue;
			$municipio->mun_viv->CssStyle = "";
			$municipio->mun_viv->CssClass = "";
			$municipio->mun_viv->ViewCustomAttributes = "";

			// mun_dep_cod
			$municipio->mun_dep_cod->HrefValue = "";
			$municipio->mun_dep_cod->TooltipValue = "";

			// mun_prv_cod
			$municipio->mun_prv_cod->HrefValue = "";
			$municipio->mun_prv_cod->TooltipValue = "";

			// mun_cod
			$municipio->mun_cod->HrefValue = "";
			$municipio->mun_cod->TooltipValue = "";

			// mun_nom
			$municipio->mun_nom->HrefValue = "";
			$municipio->mun_nom->TooltipValue = "";

			// mun_pob
			$municipio->mun_pob->HrefValue = "";
			$municipio->mun_pob->TooltipValue = "";

			// mun_hom
			$municipio->mun_hom->HrefValue = "";
			$municipio->mun_hom->TooltipValue = "";

			// mun_muj
			$municipio->mun_muj->HrefValue = "";
			$municipio->mun_muj->TooltipValue = "";

			// mun_viv
			$municipio->mun_viv->HrefValue = "";
			$municipio->mun_viv->TooltipValue = "";
		}

		// Call Row Rendered event
		if ($municipio->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$municipio->Row_Rendered();
	}

	// Export data in HTML/CSV/Word/Excel/XML/Email format
	function ExportData() {
		global $municipio;
		$utf8 = FALSE;
		$bSelectLimit = EW_SELECT_LIMIT;

		// Load recordset
		if ($bSelectLimit) {
			$this->lTotalRecs = $municipio->SelectRecordCount();
		} else {
			if ($rs = $this->LoadRecordset())
				$this->lTotalRecs = $rs->RecordCount();
		}
		$this->lStartRec = 1;

		// Export all
		if ($municipio->ExportAll) {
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
		if ($municipio->Export == "xml") {
			$XmlDoc = new cXMLDocument(EW_XML_ENCODING);
			$XmlDoc->AddRoot();
		} else {
			$ExportDoc = new cExportDocument($municipio, "h");
			$ExportDoc->ExportHeader();
			if ($ExportDoc->Horizontal) { // Horizontal format, write header
				$ExportDoc->BeginExportRow();
				$ExportDoc->ExportCaption($municipio->mun_dep_cod);
				$ExportDoc->ExportCaption($municipio->mun_prv_cod);
				$ExportDoc->ExportCaption($municipio->mun_cod);
				$ExportDoc->ExportCaption($municipio->mun_nom);
				$ExportDoc->ExportCaption($municipio->mun_pob);
				$ExportDoc->ExportCaption($municipio->mun_hom);
				$ExportDoc->ExportCaption($municipio->mun_muj);
				$ExportDoc->ExportCaption($municipio->mun_viv);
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
				$municipio->CssClass = "";
				$municipio->CssStyle = "";
				$municipio->RowType = EW_ROWTYPE_VIEW; // Render view
				$this->RenderRow();
				if ($municipio->Export == "xml") {
					$XmlDoc->AddRow();
					$XmlDoc->AddField('mun_dep_cod', $municipio->mun_dep_cod->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_prv_cod', $municipio->mun_prv_cod->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_cod', $municipio->mun_cod->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_nom', $municipio->mun_nom->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_pob', $municipio->mun_pob->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_hom', $municipio->mun_hom->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_muj', $municipio->mun_muj->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
					$XmlDoc->AddField('mun_viv', $municipio->mun_viv->ExportValue($municipio->Export, $municipio->ExportOriginalValue));
				} else {
					$ExportDoc->BeginExportRow(TRUE); // Allow CSS styles if enabled
					$ExportDoc->ExportField($municipio->mun_dep_cod);
					$ExportDoc->ExportField($municipio->mun_prv_cod);
					$ExportDoc->ExportField($municipio->mun_cod);
					$ExportDoc->ExportField($municipio->mun_nom);
					$ExportDoc->ExportField($municipio->mun_pob);
					$ExportDoc->ExportField($municipio->mun_hom);
					$ExportDoc->ExportField($municipio->mun_muj);
					$ExportDoc->ExportField($municipio->mun_viv);
					$ExportDoc->EndExportRow();
				}
			}
			$rs->MoveNext();
		}
		if ($municipio->Export <> "xml")
			$ExportDoc->ExportFooter();

		// Close recordset
		$rs->Close();

		// Clean output buffer
		if (!EW_DEBUG_ENABLED && ob_get_length())
			ob_end_clean();

		// Write BOM if utf-8
		if ($utf8 && !in_array($municipio->Export, array("email", "xml")))
			echo "\xEF\xBB\xBF";

		// Write debug message if enabled
		if (EW_DEBUG_ENABLED)
			echo ew_DebugMsg();

		// Output data
		if ($municipio->Export == "xml") {
			header("Content-Type: text/xml");
			echo $XmlDoc->XML();
		} elseif ($municipio->Export == "email") {
			$this->ExportEmail($ExportDoc->Text);
			$this->Page_Terminate($municipio->ExportReturnUrl());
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
