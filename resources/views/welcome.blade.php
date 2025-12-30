

<form method="post" action="{{url('saveform')}}">
	
	@csrf

<textarea name="question[1][]" class="form-control" placeholder="Type here.." >Q1</textarea>
<textarea name="question[2][]" class="form-control" placeholder="Type here.." >Q1</textarea>

<input type="text" placeholder="Type here.." name="answer[1][]" class="form-control" value="A11">
<input type="text" placeholder="Type here.." name="answer[1][]" class="form-control" value="A12">
<input type="text" placeholder="Type here.." name="answer[1][]" class="form-control" value="A12">

<input type="text" placeholder="Type here.." name="answer[2][]" class="form-control" value="A122">
<input type="text" placeholder="Type here.." name="answer[2][]" class="form-control" value="A122">
<input type="text" placeholder="Type here.." name="answer[2][]" class="form-control" value="A122">

<input type="submit" name="" value="Save">
</form>